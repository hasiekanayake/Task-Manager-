<template>
    <div class="container">
        <div class="header">
            <h1>📝 Task Manager</h1>
            <input
                type="text"
                v-model="search"
                class="search-input"
                placeholder="🔍 Search tasks..."
            />
        </div>

        <form class="add-task-form" @submit.prevent="addTask">
            <input
                type="text"
                v-model="newTitle"
                class="task-input"
                placeholder="Add a new task..."
                required
            />
            <button type="submit" class="add-btn">Add</button>
        </form>

        <ul class="task-list">
            <li v-for="task in filteredTasks" :key="task.id" class="task-item">
                <label class="task-label">
                    <input type="checkbox" v-model="task.is_completed" @change="toggleTask(task)" />
                    <span :class="{ done: task.is_completed }">{{ task.title }}</span>
                </label>
                <button class="delete-btn" @click="deleteTask(task.id)">🗑️</button>
            </li>
            <li v-if="filteredTasks.length === 0" class="empty-msg">No tasks found.</li>
        </ul>
    </div>
</template>

<script>
import axios from 'axios'
export default {
    name: 'TaskApp',
    data() {
        return {
            newTitle: '',
            search: '',
            tasks: []
        };
    },
    computed: {
        filteredTasks() {
            const searchTerm = this.search.toLowerCase();
            return this.tasks.filter(task => task.title.toLowerCase().includes(searchTerm));
        }
    },
    methods: {

        async fetchTasks() {
            const { data } = await axios.get('/api/tasks');
            this.tasks = data;
        },

        async addTask() {
            if (this.newTitle) {
                const { data } = await axios.post('/api/tasks', { title: this.newTitle });
                this.tasks.push(data);
                this.newTitle = '';
            }
        },

        async toggleTask(task) {
            const { data } = await axios.put(`/api/tasks/${task.id}`, { is_completed: !task.is_completed });
            task.is_completed = data.is_completed;
        }
    },

    async deleteTask(id) {
        await axios.delete(`/api/tasks/${id}`);
        this.tasks = this.tasks.filter(task => task.id !== id);
    },
    mounted() {
        this.fetchTasks();
    }
}

</script>

<style>
.container {
    max-width: 480px;
    margin: 3rem auto;
    padding: 2rem 2.5rem 2rem 2.5rem;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 4px 24px 0 rgba(0,0,0,0.08);
    font-family: 'Segoe UI', 'Arial', sans-serif;
}

.header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
}

.header h1 {
    font-size: 2rem;
    font-weight: 700;
    color: #2d3748;
    margin: 0;
}

.search-input {
    padding: 0.5rem 1rem;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    outline: none;
    transition: border 0.2s;
}
.search-input:focus {
    border: 1.5px solid #3182ce;
}

.add-task-form {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
}

.task-input {
    flex: 1;
    padding: 0.5rem 1rem;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    outline: none;
    transition: border 0.2s;
}
.task-input:focus {
    border: 1.5px solid #38a169;
}

.add-btn {
    background: linear-gradient(90deg, #38a169 0%, #48bb78 100%);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 0 1.2rem;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.add-btn:hover {
    background: linear-gradient(90deg, #2f855a 0%, #38a169 100%);
}

.task-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.task-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.7rem 0.5rem;
    border-bottom: 1px solid #f1f1f1;
    transition: background 0.2s;
}
.task-item:last-child {
    border-bottom: none;
}

.task-label {
    display: flex;
    align-items: center;
    gap: 0.7rem;
}

.task-label input[type="checkbox"] {
    accent-color: #38a169;
    width: 1.1rem;
    height: 1.1rem;
}

.task-label .done {
    text-decoration: line-through;
    color: #a0aec0;
    font-style: italic;
}

.delete-btn {
    background: none;
    border: none;
    color: #e53e3e;
    font-size: 1.2rem;
    cursor: pointer;
    padding: 0.2rem 0.5rem;
    border-radius: 6px;
    transition: background 0.2s;
}
.delete-btn:hover {
    background: #ffe5e5;
}

.empty-msg {
    text-align: center;
    color: #a0aec0;
    font-style: italic;
    padding: 1.5rem 0 0.5rem 0;
}
</style>

