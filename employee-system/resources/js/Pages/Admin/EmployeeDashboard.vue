<template>
<AuthenticatedLayout>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <!-- Headers -->
         <div class="border-b border-gray-100 px-8 py-6">
                <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                    <i class="fas fa-users-cog text-brand-yellow"></i>
                    Employee Management
                </h2>
                <p class="text-sm text-gray-500 mt-1"> Manage Employee Records Here</p>
          </div>   
        <!-- Content -->
        <div class="p-8">
                <!-- Your employee management content here -->
                 <div>
                    
                 </div>
        </div>   
    </div>
</AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { router, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    employees: Array,
});

</script>