# MusicHub – DSA Project

## Project Overview

MusicHub is a C++ based music player application developed as a Data Structures and Algorithms (DSA) project. It provides a simple graphical user interface where users can manage their music library and perform different music operations.

Users can add, delete, search, sort, and play songs. The application also provides next and previous song navigation, playlist management, queue, and playback history.

The project uses **C++, PHP, HTML, CSS, and JavaScript**. PHP connects the web interface with the C++ backend, while C++ handles the main data structure operations. Song and application data are stored in text files. No MySQL database is required.

## Group Members

| Name | Roll Number |
|---|---|
| M Mubeen Khalid | 70174674 |
| Fatema Murad | 70174910 |

## Technologies Used

- C++
- PHP
- HTML
- CSS
- JavaScript
- XAMPP
- Visual Studio 2022

## Data Structures and Algorithms

The project uses the following data structures and algorithms:

### 1. Doubly Linked List
Used to manage the music library. It supports adding, deleting, searching, and displaying songs.

### 2. Circular Linked List
Used for playlist navigation. It allows users to move to the next and previous songs.

### 3. Stack
A linked-list-based SongStack class is implemented to demonstrate stack operations.

### 4. Queue
A linked-list-based SongQueue class is implemented to demonstrate queue operations. The application's persistent playback queue is managed separately.

### 5. Linear Search
Used to search songs by title or artist.

### 6. Bubble Sort
Used to sort songs alphabetically by title.

## Project Folder Structure

```text
MusicHub/
│
├── backend/
│   ├── main.cpp
│   └── MusicHub.exe
│
├── data/
│   ├── songs.txt
│   ├── queue.txt
│   ├── history.txt
│   └── current.txt
│
├── songs/
│   └── MP3 music files
│
├── index.php
├── api.php
├── cpp_bridge.php
├── config.php
├── README.md
└── README.txt
```

## Installation and Setup

### Step 1: Install Required Software
- Install XAMPP.
- Install Visual Studio 2022 with C++ development tools.

### Step 2: Copy Project
Extract the project folder into:

```text
C:\xampp\htdocs\MusicHub
```

### Step 3: Compile C++ Backend
1. Open Visual Studio 2022.
2. Create an Empty C++ Project.
3. Add `backend/main.cpp` to the project.
4. Build the project in x64 Release or Debug mode.
5. Copy the generated executable into the backend folder.
6. Name the executable:

```text
MusicHub.exe
```

### Step 4: Configure XAMPP
1. Open XAMPP Control Panel.
2. Start Apache.
3. MySQL is not required for this project.

### Step 5: Run the Project

Open your browser and visit:

```text
http://localhost/MusicHub/
```

## Main Features

- Add new songs
- Delete songs
- Search songs by title or artist
- Sort songs alphabetically
- Play music
- Next and previous song navigation
- Manage playback queue
- View playback history
- Store song information in text files

## How the System Works

1. The user interacts with the MusicHub web interface.
2. PHP receives requests from the browser.
3. The PHP bridge executes the C++ backend.
4. C++ loads data from text files.
5. Data structures perform the requested operations.
6. Updated information is saved back into text files.
7. The result is returned to the web interface.

## Demo Video

A short demonstration video showing the project functionality will be added here.

[https://drive.google.com/file/d/1vcFdzjS2EshA8CgVQ1HmYqB69juX_l8r/view?usp=drive_link]

## Important Note

This is an educational university project developed to demonstrate the practical use of Data Structures and Algorithms in a music player application. It is designed for local demonstration using XAMPP.

## GitHub Repository

**Repository Name:** DSA-Project-70174674

**Group Members:** M Mubeen Khalid and Fatema Murad
