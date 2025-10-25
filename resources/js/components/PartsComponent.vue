<template>
  <div class="container mt-4">
    <h2>Parts</h2>
    <button class="btn btn-primary mb-3" @click="showForm = true">Add Part</button>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th @click="sort('name')">
            Name
            <span v-if="sortKey === 'name'">{{ sortAsc ? '▲' : '▼' }}</span>
          </th>
          <th @click="sort('serialnumber')">
            Serial Number
            <span v-if="sortKey === 'serialnumber'">{{ sortAsc ? '▲' : '▼' }}</span>
          </th>
          <th @click="sort('car_name')">
            Car
            <span v-if="sortKey === 'car_name'">{{ sortAsc ? '▲' : '▼' }}</span>
          </th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="part in paginatedParts" :key="part.id">
          <td>{{ part.name }}</td>
          <td>{{ part.serialnumber }}</td>
          <td>{{ part.car.name }}</td>
          <td>
            <button class="btn btn-sm btn-warning" @click="editPart(part)">Edit</button>
            <button class="btn btn-sm btn-danger" @click="deletePart(part.id)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Pagination -->
    <nav>
      <ul class="pagination">
        <li class="page-item" :class="{ disabled: currentPage === 1 }">
          <button class="page-link" @click="currentPage--">Previous</button>
        </li>
        <li
          class="page-item"
          v-for="page in totalPages"
          :key="page"
          :class="{ active: currentPage === page }"
        >
          <button class="page-link" @click="currentPage = page">{{ page }}</button>
        </li>
        <li class="page-item" :class="{ disabled: currentPage === totalPages }">
          <button class="page-link" @click="currentPage++">Next</button>
        </li>
      </ul>
    </nav>

    <!-- Form -->
    <div v-if="showForm" class="border p-3 rounded bg-light">
      <div class="mb-2">
        <input v-model="form.name" placeholder="Part Name" class="form-control">
      </div>
      <div class="mb-2">
        <input v-model="form.serialnumber" placeholder="Serial Number" class="form-control">
      </div>
      <div class="mb-2">
        <select v-model="form.car_id" class="form-select">
          <option value="">Select Car</option>
          <option v-for="car in cars" :key="car.id" :value="car.id">{{ car.name }}</option>
        </select>
      </div>
      <button class="btn btn-success me-2" @click="savePart">Save</button>
      <button class="btn btn-secondary" @click="cancelForm">Cancel</button>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
const base_url = ''; 

export default {
  data() {
    return {
      parts: [],
      cars: [],
      showForm: false,
      form: {
        id: null,
        name: '',
        serialnumber: '',
        car_id: ''
      },
      sortKey: '',
      sortAsc: true,
      currentPage: 1,
      perPage: 5
    };
  },
  computed: {
    sortedParts() {
      if (!this.sortKey) return this.parts;
      return [...this.parts].sort((a, b) => {
        let aVal = this.sortKey === 'car_name' ? a.car.name : a[this.sortKey];
        let bVal = this.sortKey === 'car_name' ? b.car.name : b[this.sortKey];
        if (aVal > bVal) return this.sortAsc ? 1 : -1;
        if (aVal < bVal) return this.sortAsc ? -1 : 1;
        return 0;
      });
    },
    paginatedParts() {
      const start = (this.currentPage - 1) * this.perPage;
      return this.sortedParts.slice(start, start + this.perPage);
    },
    totalPages() {
      return Math.ceil(this.parts.length / this.perPage);
    }
  },
  mounted() {
    this.fetchParts();
    this.fetchCars();
  },
  methods: {
    fetchParts() {
      axios.get(`${base_url}/api/parts`).then(res => this.parts = res.data);
    },
    fetchCars() {
      axios.get(`${base_url}/api/cars`).then(res => this.cars = res.data);
    },
    savePart() {
      if (this.form.id) {
        axios.put(`${base_url}/api/parts/${this.form.id}`, this.form).then(() => this.fetchParts());
      } else {
        axios.post(`${base_url}/api/parts`, this.form).then(() => this.fetchParts());
      }
      this.cancelForm();
    },
    editPart(part) {
      this.form = { ...part, car_id: part.car.id };
      this.showForm = true;
    },
    deletePart(id) {
      axios.delete(`${base_url}/api/parts/${id}`).then(() => this.fetchParts());
    },
    cancelForm() {
      this.showForm = false;
      this.form = { id: null, name: '', serialnumber: '', car_id: '' };
    },
    sort(key) {
      if (this.sortKey === key) {
        this.sortAsc = !this.sortAsc;
      } else {
        this.sortKey = key;
        this.sortAsc = true;
      }
    }
  }
};
</script>

<style scoped>
.table th, .table td {
  vertical-align: middle;
}
</style>
