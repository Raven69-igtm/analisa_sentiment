package main

import (
	"go-scraper/controllers" // <-- Tambahkan ini
	"go-scraper/database"
	"log"
	"os"

	"github.com/gofiber/fiber/v2"
	"github.com/gofiber/fiber/v2/middleware/cors"
	"github.com/joho/godotenv"
)

func main() {
	if err := godotenv.Load(); err != nil {
		log.Fatal("Error loading .env file")
	}

	database.ConnectDB()

	app := fiber.New()
	app.Use(cors.New())

	// Route Dashboard
	app.Get("/", func(c *fiber.Ctx) error {
		return c.JSON(fiber.Map{"message": "Service Golang Ready!"})
	})

	// === ROUTE BARU ===
	// Nanti Laravel akan menembak ke sini
	app.Post("/api/scrape", controllers.ScrapeData)

	port := os.Getenv("PORT")
	log.Fatal(app.Listen(":" + port))
}