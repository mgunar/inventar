<template>
  <div class="container mt-4">
    <h2>Cars</h2>
    <button class="btn btn-primary mb-3" @click="showForm = true">Add Car</button>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th @click="sort('name')">
            Name
            <span v-if="sortKey === 'name'">{{ sortAsc ? '▲' : '▼' }}</span>
          </th>
          <th @click="sort('registration_number')">
            Registration
            <span v-if="sortKey === 'registration_number'">{{ sortAsc ? '▲' : '▼' }}</span>
          </th>
          <th @click="sort('is_registered')">
            Registered?
            <span v-if="sortKey === 'is_registered'">{{ sortAsc ? '▲' : '▼' }}</span>
          </th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="car in paginatedCars" :key="car.id">
          <td>{{ car.name }}</td>
          <td>{{ car.registration_number }}</td>
          <td>{{ car.is_registered ? 'Yes' : 'No' }}</td>
          <td>
            <button class="btn btn-sm btn-warning" @click="editCar(car)">Edit</button>
            <button class="btn btn-sm btn-danger" @click="deleteCar(car.id)">Delete</button>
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
    <div v-if="showForm">
      <input v-model="form.name" placeholder="Name" class="form-control mb-2">
      <input v-model="form.registration_number" placeholder="Registration number" class="form-control mb-2">
      <label>
        <input type="checkbox" v-model="form.is_registered"> Registered
      </label>
      <button class="btn btn-success mt-2" @click="saveCar">Save</button>
      <button class="btn btn-secondary mt-2" @click="cancelForm">Cancel</button>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

const base_url = ''; 

export default {
  data() {
    return {
      cars: [],
      showForm: false,
      form: {
        id: null,
        name: '',
        registration_number: '',
        is_registered: false
      },
      sortKey: '',
      sortAsc: true,
      currentPage: 1,
      perPage: 5
    };
  },
  computed: {
    sortedCars() {
      if (!this.sortKey) return this.cars;
      return [...this.cars].sort((a, b) => {
        let result = 0;
        if (a[this.sortKey] > b[this.sortKey]) result = 1;
        if (a[this.sortKey] < b[this.sortKey]) result = -1;
        return this.sortAsc ? result : -result;
      });
    },
    paginatedCars() {
      const start = (this.currentPage - 1) * this.perPage;
      return this.sortedCars.slice(start, start + this.perPage);
    },
    totalPages() {
      return Math.ceil(this.cars.length / this.perPage);
    }
  },
  mounted() {
    this.fetchCars();
  },
  methods: {
    fetchCars() {
      axios.get(`${base_url}/api/cars`).then(res => this.cars = res.data);
    },
    saveCar() {
      if (this.form.id) {
        axios.put(`${base_url}/api/cars/${this.form.id}`, this.form).then(() => this.fetchCars());
      } else {
        axios.post(`${base_url}/api/cars`, this.form).then(() => this.fetchCars());
      }
      this.cancelForm();
    },
    editCar(car) {
      this.form = { ...car };
      this.showForm = true;
    },
    deleteCar(id) {
      axios.delete(`${base_url}/api/cars/${id}`).then(() => this.fetchCars());
    },
    cancelForm() {
      this.showForm = false;
      this.form = { id: null, name: '', registration_number: '', is_registered: false };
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
