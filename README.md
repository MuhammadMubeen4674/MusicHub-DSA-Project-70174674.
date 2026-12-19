# MusicHub-DSA-Project.
C++ Music Player using Data Structures and Algorithms 
MusicHub – C++ Music Player Using DSA

A Music Management System using C++, PHP and XAMPP

1. Project Introduction

MusicHub is a web-based Music Management System developed using C++, PHP, HTML, CSS and JavaScript.

It allows users to manage their music collection through a graphical interface. The C++ backend handles music operations using Data Structures and Algorithms, while PHP connects the website with the C++ program.

The project uses text files for data persistence instead of MySQL.

2. Group Members

Member Name

Roll Number

M Mubeen Khalid

70174674

Fatema Murad

70174910

3. Technologies Used

C++

PHP

HTML

CSS

JavaScript

XAMPP

Visual Studio 2022

4. Data Structures

The C++ backend implements the data structures required for music management.

The implemented structures and their operations are available in backend/main.cpp.

5. Project Structure

MusicHub/
│
├── backend/
│   └── main.cpp
│
├── data/
│   ├── current.txt
│   ├── history.txt
│   ├── queue.txt
│   └── songs.txt
│
├── songs/
│   └── MP3 files
│
├── index.php
├── api.php
├── cpp_bridge.php
├── config.php
├── README.txt
└── README.md

6. Main Features

Add and delete songs

Search songs

Sort music collection

Play music

Next and previous song navigation

Queue management

Playback history

Persistent data storage

7. Installation and Setup

Requirements

XAMPP

Visual Studio 2022

C++ development tools

MP3 audio files

Steps

Extract the project into C:\xampp\htdocs\MusicHub.

Start Apache from XAMPP Control Panel.

Open Visual Studio 2022.

Create an Empty C++ Project.

Add backend\main.cpp.

Build the solution using x64 and Release configuration.

Copy the generated executable into backend.

Rename it to MusicHub.exe.

Add the required MP3 files into the songs folder.

Open the following URL:

http://localhost/MusicHub/

Note: MySQL is not required.

8. Data Storage

MusicHub uses text files to store:

Song records

Current song

Playback history

Queue information

The C++ program loads the data, performs operations and saves updated information back into the text files.

9. Demo Video

A short demonstration video showing the project functionality will be added here.

[(https://drive.google.com/file/d/1IoXpS9SMcC4CJJJOF51aj-r9kuztJ9cO/view?usp=drive_link)]

10. Running the Project

The C++ source code is included in this repository. The Windows executable must be compiled separately using Visual Studio 2022.

For complete setup instructions and troubleshooting, refer to README.txt.

11. Repository Information

Project: MusicHub
Course: Data Structures and Algorithms
Repository: DSA-Project-70174674

GitHub: Add repository URL here.
[https://github.com/MuhammadMubeen4674/MusicHub-DSA-Project-70174674./]
