package controllers

import (
	"encoding/json"
	"fmt"
	"go-scraper/database"
	"go-scraper/models"
	"net/http"
	"net/url"
	"os"
	"time"

	"github.com/gofiber/fiber/v2"
)

type ScrapeRequest struct {
	Url       string `json:"url"`
	ProjectID uint   `json:"project_id"`
}

// Struktur JSON balasan dari YouTube API
type YouTubeResponse struct {
	Items []struct {
		Snippet struct {
			TopLevelComment struct {
				Snippet struct {
					TextOriginal string `json:"textOriginal"`
					AuthorDisplayName string `json:"authorDisplayName"`
				} `json:"snippet"`
			} `json:"topLevelComment"`
		} `json:"snippet"`
	} `json:"items"`
}

func ScrapeData(c *fiber.Ctx) error {
	var req ScrapeRequest
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"error": "Invalid Input"})
	}

	// 1. Ambil Video ID dari URL (misal: v=klnvttPfOUM)
	u, err := url.Parse(req.Url)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"error": "Invalid URL"})
	}
	videoID := u.Query().Get("v")
	if videoID == "" {
		return c.Status(400).JSON(fiber.Map{"error": "Video ID not found"})
	}

	// 2. Tembak YouTube Data API
	apiKey := os.Getenv("YOUTUBE_API_KEY")
	apiUrl := fmt.Sprintf("https://www.googleapis.com/youtube/v3/commentThreads?part=snippet&videoId=%s&key=%s&maxResults=100", videoID, apiKey)

	resp, err := http.Get(apiUrl)
	if err != nil || resp.StatusCode != 200 {
		return c.Status(500).JSON(fiber.Map{"error": "Gagal akses YouTube API. Cek Quota/API Key."})
	}
	defer resp.Body.Close()

	// 3. Baca Data JSON dari YouTube
	var ytData YouTubeResponse
	if err := json.NewDecoder(resp.Body).Decode(&ytData); err != nil {
		return c.Status(500).JSON(fiber.Map{"error": "Gagal parsing JSON"})
	}

	// 4. Simpan Komentar ke Database MySQL
	count := 0
	for _, item := range ytData.Items {
		commentText := item.Snippet.TopLevelComment.Snippet.TextOriginal
		author := item.Snippet.TopLevelComment.Snippet.AuthorDisplayName

		// Masukkan ke database
		newComment := models.Comment{
			ProjectID:    req.ProjectID,
			Author:       author,
			TextOriginal: commentText,
			CreatedAt:    time.Now(),
		}
		database.DB.Create(&newComment)
		count++
	}

	// 5. Update Status Project
	var project models.Project
	if result := database.DB.First(&project, req.ProjectID); result.Error == nil {
		project.Status = "scraping_completed"
		project.UpdatedAt = time.Now()
		database.DB.Save(&project)
	}

	return c.JSON(fiber.Map{
		"status":      "success",
		"message":     fmt.Sprintf("Berhasil mengambil %d komentar!", count),
	})
}