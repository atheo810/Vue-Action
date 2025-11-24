<script setup>
import { ref } from "vue";

const cities = [
    { name: "Denpasar", lat: -8.65, lon: 115.22 },
    { name: "Jakarta", lat: -6.17, lon: 106.82 },
    { name: "Surabaya", lat: -7.25, lon: 112.75 },
];

const selectedCity = ref(cities[0]);
const loading = ref(false);
const error = ref("");
const weather = ref(null);

const fetchWeather = async () => {
    loading.value = true;
    error.value = "";
    weather.value = null;

    try {
        const url = `https://api.open-meteo.com/v1/forecast?latitude=${selectedCity.value.lat}&longitude=${selectedCity.value.lon}&current_weather=true`;
        const res = await fetch(url);

        if (!res.ok) {
            throw new Error("Failed to fetch weather");
        }

        const data = await res.json();
        weather.value = data.current_weather;
    } catch (e) {
        error.value = e.message || "Something went wrong";
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <div class="py-8">
        <div class="max-w-xl mx-auto bg-white shadow-md rounded-xl p-6">
            <h1 class="text-2xl font-bold mb-4 text-gray-800">
                Simple Weather App
            </h1>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Select City
                </label>
                <select
                    v-model="selectedCity"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                >
                    <option
                        v-for="city in cities"
                        :key="city.name"
                        :value="city"
                    >
                        {{ city.name }}
                    </option>
                </select>
            </div>

            <button
                @click="fetchWeather"
                class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
                Get Weather
            </button>

            <div class="mt-6">
                <p v-if="loading" class="text-gray-500 text-sm">
                    Loading weather...
                </p>
                <p v-if="error" class="text-red-500 text-sm">{{ error }}</p>

                <div
                    v-if="weather && !loading"
                    class="mt-4 p-4 bg-indigo-50 rounded-lg"
                >
                    <h2 class="text-lg font-semibold mb-2">
                        {{ selectedCity.name }}
                    </h2>
                    <p class="text-sm text-gray-700">
                        Temperature:
                        <span class="font-semibold"
                            >{{ weather.temperature }} °C</span
                        >
                    </p>
                    <p class="text-sm text-gray-700">
                        Wind speed:
                        <span class="font-semibold"
                            >{{ weather.windspeed }} km/h</span
                        >
                    </p>
                    <p class="text-sm text-gray-700">
                        Time:
                        <span class="font-semibold">{{ weather.time }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
