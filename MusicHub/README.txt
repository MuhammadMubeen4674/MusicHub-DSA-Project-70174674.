MUSICHUB - XAMPP + PHP + C++ DSA (NO MYSQL)

PROJECT STRUCTURE
- index.php: website
- api.php: receives browser requests
- cpp_bridge.php: safely starts the C++ executable
- config.php: project paths
- backend/main.cpp: DSA implementation and command-line interface
- backend/MusicHub.exe: YOU BUILD THIS in Visual Studio
- data/*.txt: persistence files (not a database)
- songs/*.mp3: your audio files

IMPORTANT
This package includes C++ source code, not a Windows executable. Build the executable yourself in Visual Studio.
The PHP bridge starts a fresh C++ process for each request. The C++ program loads the text files into its DSA structures, performs the operation, and saves changes back to text files. This allows the data to remain between requests without MySQL.

SETUP
1. Extract this folder into:
   C:\xampp\htdocs\MusicHub

2. Open XAMPP Control Panel and start Apache. MySQL is not needed.

3. Open Visual Studio 2022.
   - Create an Empty Project (C++).
   - Add backend\main.cpp to the project.
   - Build > Build Solution.
   - Set configuration to x64 and Release (or Debug).
   - Find the generated .exe in the project's x64\Release or x64\Debug folder.
   - Copy it into:
     C:\xampp\htdocs\MusicHub\backend\MusicHub.exe

4. Confirm PHP can run external processes:
   - Open C:\xampp\php\php.ini
   - Search for disable_functions.
   - Make sure proc_open is NOT listed there.
   - Restart Apache after changing php.ini.
   Do not disable Windows security protections.

5. Put real MP3 files into:
   C:\xampp\htdocs\MusicHub\songs
   Use these exact initial names, or edit data\songs.txt:
   song1.mp3, song2.mp3, song3.mp3, song4.mp3, song5.mp3

6. Open:
   http://localhost/MusicHub/

7. Test add, delete, search, sort, play, next/previous, queue and history.

TROUBLESHOOTING
- "C++ executable not found": the compiled file must be named MusicHub.exe and placed in backend.
- "proc_open is disabled": remove proc_open from disable_functions in php.ini and restart Apache.
- "C++ returned invalid JSON" or "C++ program failed": compile backend\main.cpp as a console application and check that data folder exists and is writable.
- "Audio file not found": place the MP3 in the project's songs folder and enter only its filename.
- If Windows blocks execution, check the executable path and file permissions.

DATA
No MySQL database is used. Text files in data folder store song records, history, queue and current song.
This is a local educational demo. Do not expose it publicly or use it as a production music service.
