<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    post: {
        type: Object
    }
})

const form = useForm({
    id: props.post.id,
    titulo: props.post.titulo,
    contenido: props.post.contenido
})

const update = () => {

    const ruta = route('post.update')

    form.post(ruta, {
        onSuccess: (response) => {
            
        }
    })
}


</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Edit Post
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <div class="p-6 text-gray-900">

                        <h2 class="text-2xl font-bold mb-6">Editar Post</h2>

                        <form @submit.prevent="update" class="space-y-5">
                            <div>
                                <label for="titulo" class="block text-sm font-medium text-gray-700 mb-1">
                                    Título
                                </label>
                                <input 
                                    type="text" 
                                    id="titulo" 
                                    name="titulo"
                                    v-model="form.titulo"
                                    autocomplete="off"
                                    required
                                    placeholder="" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                                >
                            </div>

                            <div>
                                <label for="contenido" class="block text-sm font-medium text-gray-700 mb-1">
                                    Contenido
                                </label>
                                <textarea 
                                    id="contenido" 
                                    name="contenido"
                                    autocomplete="off"
                                    v-model="form.contenido"
                                    rows="5" 
                                    required
                                    placeholder="" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-y"
                                ></textarea>
                            </div>

                            <div class="flex justify-end">
                                <button 
                                    type="submit" 
                                    class="px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200 transition dynamic-shadow"
                                >
                                    Guardar
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>