package database

import (
	"fmt"
	"go-scraper/models"
	"log"
	"os"

	"gorm.io/driver/mysql"
	"gorm.io/gorm"
)

var DB *gorm.DB

func ConnectDB() {
	user := os.Getenv("DB_USER")
	password := os.Getenv("DB_PASSWORD")
	host := os.Getenv("DB_HOST")
	port := os.Getenv("DB_PORT")
	dbname := os.Getenv("DB_NAME")

	// Format DSN (Data Source Name) MySQL
	dsn := fmt.Sprintf("%s:%s@tcp(%s:%s)/%s?charset=utf8mb4&parseTime=True&loc=Local",
		user, password, host, port, dbname)

	database, err := gorm.Open(mysql.Open(dsn), &gorm.Config{})

	if err != nil {
		log.Fatal("Gagal koneksi ke Database! Cek .env anda. Error: ", err)
	}

	fmt.Println("✅ Koneksi Database Berhasil!")

	// AutoMigrate opsional karena sudah dihandle Laravel, 
	// tapi bagus untuk memastikan struct Go sesuai.
	database.AutoMigrate(&models.Project{}, &models.Comment{})

	DB = database
}