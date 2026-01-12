let db;
const request = indexedDB.open("banco_socorro", 1);

request.onupgradeneeded = e => {
    db = e.target.result;
    db.createObjectStore("triagens", { autoIncrement: true });
};

request.onsuccess = e => db = e.target.result;
