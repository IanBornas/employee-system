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
            <!-- Search and Filter Section -->
            <div class="mb-6 flex items-center justify-between gap-4">
                <div class="flex-1 max-w-md">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input 
                            type="text" 
                            placeholder="Search employees..." 
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                        />
                    </div>
                </div>

               <!-- Updated button with click handler -->
                <button 
                    @click="openCreateModal"
                    class="px-4 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg transition-colors flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    Add Employee
                </button>
            
            </div>   
        </div> 

         <!-- Table -->
            <div class="border border-gray-200 rounded-xl overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Name
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Position
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Department
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Status
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Actions
                            </th>

                        </tr>
                    </thead>
                </table>
            </div>

        <!-- Pagination -->
            <div class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Showing <span class="font-medium">1</span> to <span class="font-medium">2</span> of <span class="font-medium">2</span> employees
                </div>
                <div class="flex gap-2">
                    <button class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="px-3 py-2 bg-yellow-500 text-white rounded-lg text-sm font-medium">
                        1
                    </button>
                    <button class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
    </div>
</AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { router, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const route = window.route;

const props = defineProps({
    employees: Array,
});

const searchQuery = ref('');

//create Employee
const openCreateModal = () => {
    router.visit(route('admin.employees.create'));
}

const editEmployee = (id) => {
    // TODO: Implement edit functionality
    console.log('Edit employee:', id);
};

const viewEmployee = (id) => {
    // TODO: Implement view functionality
    console.log('View employee:', id);
};

const deleteEmployee = (id) => {
    if (confirm('Are you sure you want to delete this employee?')) {
        // TODO: Implement delete functionality
        console.log('Delete employee:', id);
    }
};
</script>