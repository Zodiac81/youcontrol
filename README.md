# YouControl App

A simple Yii2 + Docker test application.

## Setup Instructions
To run this app with docker follow this simple steps:

1. Run in console - make build
2. Then - make up
3. Make sure ports 8080, 27017, 6379 and 3307 are free on your system.
4. And - make run-all. This will run migrations for mysql and mongoDb and seeds new table with fake data.
5. To start sending email func use follow console command. 
   Enter the php-fpm container instance - make php-fpm
6. Then run - php yii email-sender/send. This will show you how many emails will be sent and in successful case result message. 