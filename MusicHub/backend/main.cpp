#include <iostream>
#include <fstream>
#include <sstream>
#include <string>
#include <vector>
#include <algorithm>
#include <cctype>
#include <cstdlib>

using namespace std;

const string DATA_DIR = "data/";

struct Song {
    int id;
    string title, artist, duration, filename;
};

string jsonEscape(const string& s) {
    string out;
    for (char c : s) {
        switch (c) {
        case '"': out += "\\\""; break;
        case '\\': out += "\\\\"; break;
        case '\n': out += "\\n"; break;
        case '\r': out += "\\r"; break;
        case '\t': out += "\\t"; break;
        default: out += c;
        }
    }
    return out;
}

void printSong(const Song& s) {
    cout << "{\"id\":" << s.id
         << ",\"title\":\"" << jsonEscape(s.title)
         << "\",\"artist\":\"" << jsonEscape(s.artist)
         << "\",\"duration\":\"" << jsonEscape(s.duration)
         << "\",\"filename\":\"" << jsonEscape(s.filename) << "\"}";
}

struct DLLNode {
    Song song;
    DLLNode* next;
    DLLNode* previous;
    DLLNode(const Song& s) : song(s), next(NULL), previous(NULL) {}
};

class DoublyLinkedList {
    DLLNode* head;
    DLLNode* tail;
public:
    DoublyLinkedList() : head(NULL), tail(NULL) {}
    ~DoublyLinkedList() {
        DLLNode* p = head;
        while (p) { DLLNode* t=p; p=p->next; delete t; }
    }
    void add(const Song& s) {
        DLLNode* n = new DLLNode(s);
        if (!head) head=tail=n;
        else { tail->next=n; n->previous=tail; tail=n; }
    }
    bool remove(int id) {
        DLLNode* p=head;
        while (p && p->song.id != id) p=p->next;
        if (!p) return false;
        if (p->previous) p->previous->next=p->next; else head=p->next;
        if (p->next) p->next->previous=p->previous; else tail=p->previous;
        delete p; return true;
    }
    Song* find(int id) {
        DLLNode* p=head;
        while (p) { if (p->song.id==id) return &p->song; p=p->next; }
        return NULL;
    }
    vector<Song> all() const {
        vector<Song> v; DLLNode* p=head;
        while(p){v.push_back(p->song);p=p->next;} return v;
    }
    vector<Song> search(string key) const {
        vector<Song> v;
        transform(key.begin(),key.end(),key.begin(),[](unsigned char c){return (char)tolower(c);});
        DLLNode* p=head;
        while(p){
            string t=p->song.title, a=p->song.artist;
            transform(t.begin(),t.end(),t.begin(),[](unsigned char c){return (char)tolower(c);});
            transform(a.begin(),a.end(),a.begin(),[](unsigned char c){return (char)tolower(c);});
            if(t.find(key)!=string::npos || a.find(key)!=string::npos) v.push_back(p->song);
            p=p->next;
        }
        return v;
    }
    void sortByTitle() {
        for(DLLNode* i=head;i;i=i->next)
            for(DLLNode* j=i->next;j;j=j->next)
                if(i->song.title>j->song.title) swap(i->song,j->song);
    }
};

struct CNode { Song song; CNode* next; CNode(const Song&s):song(s),next(NULL){} };
class CircularPlaylist {
    CNode* tail;
    CNode* current;
public:
    CircularPlaylist():tail(NULL),current(NULL){}
    ~CircularPlaylist(){clear();}
    void clear(){
        if(!tail)return;
        CNode* p=tail->next; tail->next=NULL;
        while(p){CNode*t=p;p=p->next;delete t;}
        tail=current=NULL;
    }
    void add(const Song&s){
        CNode*n=new CNode(s);
        if(!tail){tail=current=n;n->next=n;}
        else{n->next=tail->next;tail->next=n;tail=n;}
    }
    bool remove(int id){
        if(!tail)return false;
        CNode*prev=tail; CNode*p=tail->next;
        do{
            if(p->song.id==id){
                if(p==prev)tail=current=NULL;
                else{prev->next=p->next;if(p==tail)tail=prev;if(p==current)current=p->next;}
                delete p;return true;
            }
            prev=p;p=p->next;
        }while(p!=tail->next);
        return false;
    }
    bool setCurrent(int id){
        if(!tail)return false;
        CNode*p=tail->next;
        do{if(p->song.id==id){current=p;return true;}p=p->next;}while(p!=tail->next);
        return false;
    }
    bool next(Song&out){if(!current)return false;current=current->next;out=current->song;return true;}
    bool previous(Song&out){
        if(!current)return false;
        CNode*p=current;while(p->next!=current)p=p->next;
        current=p;out=current->song;return true;
    }
};

struct StackNode { Song song; StackNode* next; StackNode(const Song&s):song(s),next(NULL){} };
class SongStack {
    StackNode* topNode;
public:
    SongStack():topNode(NULL){}
    ~SongStack(){while(topNode){StackNode*t=topNode;topNode=topNode->next;delete t;}}
    void push(const Song&s){StackNode*n=new StackNode(s);n->next=topNode;topNode=n;}
    vector<Song> all()const{vector<Song>v;StackNode*p=topNode;while(p){v.push_back(p->song);p=p->next;}return v;}
};

struct QueueNode { Song song; QueueNode* next; QueueNode(const Song&s):song(s),next(NULL){} };
class SongQueue {
    QueueNode* frontNode; QueueNode* rearNode;
public:
    SongQueue():frontNode(NULL),rearNode(NULL){}
    ~SongQueue(){while(frontNode){QueueNode*t=frontNode;frontNode=frontNode->next;delete t;}}
    void enqueue(const Song&s){QueueNode*n=new QueueNode(s);if(!rearNode)frontNode=rearNode=n;else{rearNode->next=n;rearNode=n;}}
    bool dequeue(Song&out){if(!frontNode)return false;QueueNode*t=frontNode;out=t->song;frontNode=frontNode->next;if(!frontNode)rearNode=NULL;delete t;return true;}
    vector<Song> all()const{vector<Song>v;QueueNode*p=frontNode;while(p){v.push_back(p->song);p=p->next;}return v;}
};

vector<string> split(const string& line) {
    vector<string> fields; string field; stringstream ss(line);
    while(getline(ss,field,'|')) fields.push_back(field);
    return fields;
}
vector<Song> readSongs() {
    vector<Song> songs; ifstream in(DATA_DIR+"songs.txt"); string line;
    while(getline(in,line)){
        vector<string> f=split(line);
        if(f.size()==5){Song s; s.id=atoi(f[0].c_str());s.title=f[1];s.artist=f[2];s.duration=f[3];s.filename=f[4];songs.push_back(s);}
    }
    return songs;
}
void writeSongs(const vector<Song>& songs) {
    ofstream out(DATA_DIR+"songs.txt",ios::trunc);
    for(const Song&s:songs)out<<s.id<<"|"<<s.title<<"|"<<s.artist<<"|"<<s.duration<<"|"<<s.filename<<"\n";
}
void writeIds(const string& file,const vector<int>& ids) {
    ofstream out(DATA_DIR+file,ios::trunc);for(int id:ids)out<<id<<"\n";
}
vector<int> readIds(const string& file) {
    vector<int> ids;ifstream in(DATA_DIR+file);int id;while(in>>id)ids.push_back(id);return ids;
}
void outputArray(const vector<Song>& songs) {
    cout<<"[";
    for(size_t i=0;i<songs.size();++i){if(i)cout<<",";printSong(songs[i]);}
    cout<<"]";
}
void outputError(const string& message) { cout<<"{\"error\":\""<<jsonEscape(message)<<"\"}"; }

int main(int argc,char*argv[]) {
    if(argc<2){outputError("Missing command.");return 1;}
    string command=argv[1];

    // Create data directory/files during first run.
    // The directory itself is created by the project setup; files are created below if absent.
    ifstream check(DATA_DIR+"songs.txt");
    if(!check.good()){
        ofstream init(DATA_DIR+"songs.txt");
        init<<"1|Perfect|Ed Sheeran|4:23|song1.mp3\n"
            <<"2|Believer|Imagine Dragons|3:24|song2.mp3\n"
            <<"3|Shape of You|Ed Sheeran|3:53|song3.mp3\n"
            <<"4|Faded|Alan Walker|3:32|song4.mp3\n"
            <<"5|Night Changes|One Direction|4:00|song5.mp3\n";
    }
    check.close();

    vector<Song> songs=readSongs();
    DoublyLinkedList library;
    CircularPlaylist playback;
    for(const Song&s:songs){library.add(s);playback.add(s);}

    if(command=="list"){outputArray(library.all());return 0;}

    if(command=="add"){
        if(argc!=6){outputError("Add requires title, artist, duration and filename.");return 1;}
        Song s; s.id=1;for(const Song&x:songs)if(x.id>=s.id)s.id=x.id+1;
        s.title=argv[2];s.artist=argv[3];s.duration=argv[4];s.filename=argv[5];
        songs.push_back(s);writeSongs(songs);printSong(s);return 0;
    }

    if(command=="delete"){
        if(argc<3){outputError("Song ID is required.");return 1;}
        int id=atoi(argv[2]);
        if(!library.remove(id)){outputError("Song not found.");return 1;}
        vector<Song> updated;
        for(const Song&s:songs)if(s.id!=id)updated.push_back(s);
        writeSongs(updated);
        vector<int> h=readIds("history.txt"),q=readIds("queue.txt");
        h.erase(remove(h.begin(),h.end(),id),h.end());
        q.erase(remove(q.begin(),q.end(),id),q.end());
        writeIds("history.txt",h);writeIds("queue.txt",q);
        ofstream cur(DATA_DIR+"current.txt");cur<<0;
        cout<<"{\"message\":\"Song deleted.\"}";return 0;
    }

    if(command=="search"){
        string key=argc>=3?argv[2]:"";
        outputArray(library.search(key));return 0;
    }

    if(command=="sort"){
        library.sortByTitle();writeSongs(library.all());outputArray(library.all());return 0;
    }

    if(command=="play" || command=="next" || command=="previous"){
        Song chosen; bool ok=false;
        if(command=="play"){
            if(argc<3){outputError("Song ID is required.");return 1;}
            int id=atoi(argv[2]);Song*p=library.find(id);
            if(p){chosen=*p;ok=playback.setCurrent(id);}
        } else {
            int currentId=0;ifstream curIn(DATA_DIR+"current.txt");curIn>>currentId;
            if(currentId==0 && !songs.empty()){currentId=songs[0].id;playback.setCurrent(currentId);}
            else playback.setCurrent(currentId);
            if(command=="next")ok=playback.next(chosen);
            else ok=playback.previous(chosen);
        }
        if(!ok){outputError("No playable song found.");return 1;}
        {ofstream cur(DATA_DIR+"current.txt");cur<<chosen.id;}
        vector<int> ids=readIds("history.txt");ids.insert(ids.begin(),chosen.id);
        if(ids.size()>50)ids.resize(50);writeIds("history.txt",ids);
        printSong(chosen);return 0;
    }

    if(command=="history" || command=="queue"){
        string file=(command=="history")?"history.txt":"queue.txt";
        vector<int> ids=readIds(file);vector<Song> result;
        if(command=="history"){
            for(int id:ids)for(const Song&s:songs)if(s.id==id){result.push_back(s);break;}
        }else{
            for(int id:ids)for(const Song&s:songs)if(s.id==id){result.push_back(s);break;}
        }
        outputArray(result);return 0;
    }

    if(command=="queue_add"){
        if(argc<3){outputError("Song ID is required.");return 1;}
        int id=atoi(argv[2]);bool found=false;
        for(const Song&s:songs)if(s.id==id)found=true;
        if(!found){outputError("Song not found.");return 1;}
        vector<int> ids=readIds("queue.txt");ids.push_back(id);writeIds("queue.txt",ids);
        cout<<"{\"message\":\"Added to queue.\"}";return 0;
    }

    if(command=="queue_play"){
        vector<int> ids=readIds("queue.txt");
        if(ids.empty()){outputError("Queue is empty.");return 1;}
        int id=ids.front();ids.erase(ids.begin());writeIds("queue.txt",ids);
        Song* p=library.find(id);if(!p){outputError("Queued song no longer exists.");return 1;}
        Song chosen=*p;playback.setCurrent(id);
        {ofstream cur(DATA_DIR+"current.txt");cur<<id;}
        vector<int> h=readIds("history.txt");h.insert(h.begin(),id);if(h.size()>50)h.resize(50);writeIds("history.txt",h);
        printSong(chosen);return 0;
    }

    outputError("Unknown C++ command.");return 1;
}
