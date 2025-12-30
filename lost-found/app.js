const SEED_DATA = [
    {
        "id": 1,
        "type": "Lost",
        "item": "ID Card",
        "category": "Documents",
        "place": "Library",
        "description": "Blue lanyard, Student ID",
        "contact": "Hostel A Room 203",
        "status": "Pending",
        "date": "2025-12-30"
    }
];

class LostFoundService {
    constructor() {
        this.STORAGE_KEY = 'lostFoundData';
        this.init();
    }

    init() {
        if (!localStorage.getItem(this.STORAGE_KEY)) {
            localStorage.setItem(this.STORAGE_KEY, JSON.stringify(SEED_DATA));
        }
    }

    getAllItems() {
        return JSON.parse(localStorage.getItem(this.STORAGE_KEY) || '[]');
    }

    saveItem(item) {
        const items = this.getAllItems();
        const newItem = {
            ...item,
            id: Date.now(), // Simple ID generation
            status: 'Pending',
            date: new Date().toISOString().split('T')[0]
        };
        items.push(newItem);
        localStorage.setItem(this.STORAGE_KEY, JSON.stringify(items));
        return newItem;
    }

    updateStatus(id, status) {
        const items = this.getAllItems();
        const index = items.findIndex(i => i.id == id);
        if (index !== -1) {
            items[index].status = status;
            localStorage.setItem(this.STORAGE_KEY, JSON.stringify(items));
            return true;
        }
        return false;
    }

    deleteItem(id) {
        let items = this.getAllItems();
        items = items.filter(i => i.id != id);
        localStorage.setItem(this.STORAGE_KEY, JSON.stringify(items));
    }
}

const service = new LostFoundService();
