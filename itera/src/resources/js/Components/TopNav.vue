<script setup>
/*Barra de navegación superior*/

import { Link, router } from '@inertiajs/vue3';
//Hook para acceder a la información de la 
//página actual
import { usePage } from '@inertiajs/vue3';
import { ref, watch, onBeforeUnmount } from 'vue';
import searchIcon from "@/Components/Icons/lupa-black.png";

//Obtener datos de usuario
const page = usePage();
//Almacena los datos del usuario autentificado
const user = page.props.auth.user;

//Buscador
const initialQuery = new URLSearchParams(window.location.search).get('q') ?? '';
const searchQuery = ref(initialQuery);
let debounceTimer = null;


//Desplegable contraído por defecto
const isOpen = ref(false);

function toggleMenu() {
    isOpen.value = !isOpen.value;
}

function firstLetter(name) {
    if (!name) return '';
    return name.charAt(0).toUpperCase();
}

function logout() {
    router.post(route('logout'))
}


// Funciones del buscador
function submitSearch(value) {
    const trimmed = value.trim();

    // Cambia '/pictures' por la URL real de tu vista de imágenes
    router.get('/home', trimmed ? { q: trimmed } : {}, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

watch(searchQuery, (newValue) => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        submitSearch(newValue);
    }, 300);
});

onBeforeUnmount(() => {
    clearTimeout(debounceTimer);
});

function handleEnter() {
    clearTimeout(debounceTimer);
    submitSearch(searchQuery.value);
}

</script>
<template>

    <!-- Nav superior -->
    <nav class="h-16 gap-2  border-b flex items-center p-2 fixed top-0 left-16 right-0 z-10 bg-color-primary  ">
        <!--Buscador-->
        <div
            class="hover:cursor-pointer flex w-full p-2 gap-2 bg-color-tertiary rounded-md items-center transition-all duration-200 focus-within:ring-2 focus-within:ring-color-active focus-within:border-color-active">
            <img class="w-6 h-6 " :src="searchIcon" alt="search">
            <input v-model="searchQuery" @keydown.enter.stop.prevent="handleEnter"
                class="w-full border-none rounded-md bg-color-tertiary" type="text" placeholder="Search">
        </div>
        <!--Perfil-->
        <div class="relative flex  items-center">
            <div>
                <div class=" flex flex-col w-10 h-10 bg-color-tertiary text-center rounded-full  justify-center ">
                    {{ firstLetter(user.name) }}
                </div>

            </div>
            <p class="cursor-pointer p-0.5 m-1 hover:bg-color-tertiary rounded-md" @click="toggleMenu">&#9660;</p>
        </div>
        <!--Menú desplegable-->
        <div v-if="isOpen" class=" flex flex-col absolute bg-color-primary p-2 rounded-md top-16 right-2 gap-1">

            <p>{{ user.name }}</p>
            <Link :href="route('profile.edit')"> Perfil </Link>
            <button @click="logout">Cerrar sesión</button>
        </div>

    </nav>

</template>