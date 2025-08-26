# MP3 to HLS Converter

This is a Laravel application designed to convert MP3 files to HLS (HTTP Live Streaming) format, especially for use on shared hosting environments where FFmpeg might have limitations.

## About The Project

This project provides a simple way to upload MP3 files, convert them to HLS format, and then provides a way to stream the HLS format. This is useful for developers who want to provide audio streaming services on shared hosting environments.

## Getting Started

To get a local copy up and running follow these simple example steps.

### Prerequisites

*   PHP >= 8.1
*   Composer
*   Node.js
*   NPM
*   A database (MySQL, PostgreSQL, SQLite, etc.)

### Installation

1.  Clone the repo
    ```sh
    git clone https://github.com/QuaPrimo/mp3-hls-converter-for-shared-server.git
    ```
2.  Install PHP dependencies
    ```sh
    composer install
    ```
3.  Install NPM packages
    ```sh
    npm install
    ```
4.  Create a copy of your .env file
    ```sh
    cp .env.example .env
    ```
5.  Generate an app encryption key
    ```sh
    php artisan key:generate
    ```
6.  Run the database migrations
    ```sh
    php artisan migrate
    ```
7.  Start the server
    ```sh
    php artisan serve
    ```

## Usage

1.  Upload your MP3 files through the application.
2.  The application will automatically convert the MP3 files to HLS format.
3.  You can then use the generated HLS playlist URL to stream the audio in your application.

## Contributing

Contributions are what make the open source community such an amazing place to learn, inspire, and create. Any contributions you make are **greatly appreciated**.

If you have a suggestion that would make this better, please fork the repo and create a pull request. You can also simply open an issue with the tag "enhancement".

1.  Fork the Project
2.  Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3.  Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4.  Push to the Branch (`git push origin feature/AmazingFeature`)
5.  Open a Pull Request

## License

Distributed under the MIT License. See `LICENSE` for more information.