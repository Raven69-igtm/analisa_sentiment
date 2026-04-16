package models

import (
	"time"
)

// Project struct menyesuaikan tabel 'projects' di Laravel
type Project struct {
	ID        uint      `json:"id" gorm:"primaryKey"`
	Title     string    `json:"title"`
	Url       string    `json:"url"`
	Status    string    `json:"status"` // pending, scraping, completed
	CreatedAt time.Time `json:"created_at"`
	UpdatedAt time.Time `json:"updated_at"`
}

// Comment struct menyesuaikan tabel 'comments' di Laravel
type Comment struct {
	ID             uint      `json:"id" gorm:"primaryKey"`
	ProjectID      uint      `json:"project_id"`
	Author         string    `json:"author"`
	TextOriginal   string    `json:"text_original"`
	TextClean      string    `json:"text_clean"`
	SentimentLabel string    `json:"sentiment_label"`
	CreatedAt      time.Time `json:"created_at"`
}