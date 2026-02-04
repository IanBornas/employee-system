<template>
<AuthenticatedLayout>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <!-- Header -->
        <div class="border-b border-gray-100 px-8 py-6">
            <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                <i class="fas fa-users-cog text-brand-yellow"></i>
                Employee Management
            </h2>
            <p class="text-sm text-gray-500 mt-1">Manage Employee Records Here</p>
        </div>   
        
        <!-- Content -->
        <div class="p-8">
            <!-- Search and Filter Section -->
            <div class="mb-6 flex items-center justify-between gap-4">
                <div class="flex-1 max-w-md">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input 
                            v-model="searchQuery"
                            type="text" 
                            placeholder="Search employees..." 
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                        />
                    </div>
                </div>
                <button 
                    @click="openCreateModal"
                    class="px-4 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg transition-colors flex items-center gap-2"
                >
                    <i class="fas fa-plus"></i>
                    Add Employee
                </button>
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
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- Real Data Rows -->
                        <tr 
                            v-for="employee in filteredEmployees" 
                            :key="employee.id"
                            class="hover:bg-gray-50 transition-colors"
                        >
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div 
                                        :class="`w-10 h-10 rounded-full bg-${employee.avatar_color}-500 flex items-center justify-center text-white font-semibold`"
                                    >
                                        {{ employee.initials }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ employee.name }}</div>
                                        <div class="text-xs text-gray-500">{{ employee.email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ employee.position }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ employee.department }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span 
                                    :class="getStatusClasses(employee.status)"
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                                >
                                    <i 
                                        :class="getStatusIconClass(employee.status)"
                                        class="fas fa-circle text-[6px] mr-1.5"
                                    ></i>
                                    {{ getStatusLabel(employee.status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <div class="flex items-center justify-end gap-2">
                                    <button 
                                        @click="editEmployee(employee.id)"
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" 
                                        title="Edit"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <button 
                                        @click="deleteEmployee(employee.id)"
                                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" 
                                        title="Delete"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Empty State -->
                        <tr v-if="filteredEmployees.length === 0">
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <i class="fas fa-users text-4xl mb-3 text-gray-300"></i>
                                    <p class="text-sm font-medium">No employees found</p>
                                    <p class="text-xs mt-1">
                                        {{ searchQuery ? 'Try adjusting your search' : 'Add your first employee to get started' }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Info -->
            <div class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Showing <span class="font-medium">{{ filteredEmployees.length }}</span> 
                    of <span class="font-medium">{{ employees?.length || 0 }}</span> employees
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <DeleteConfirmationModal
        :show="showDeleteModal"
        :employee-name="employeeToDelete?.name"
        :employee-position="employeeToDelete?.position"
        @close="closeDeleteModal"
        @confirm="confirmDelete"
        ref="deleteModalRef"
    />
</AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteConfirmationModal from '@/Components/DeleteConfirmationModal.vue';
import { router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const route = window.route;

const props = defineProps({
    employees: Array,
});

const searchQuery = ref('');

// Delete Modal State
const showDeleteModal = ref(false);
const employeeToDelete = ref(null);
const deleteModalRef = ref(null);

// Filters employees based on search query
const filteredEmployees = computed(() => {
    if (!searchQuery.value) {
        return props.employees || [];
    }

    const query = searchQuery.value.toLowerCase();
    return (props.employees || []).filter(employee => 
        employee.name.toLowerCase().includes(query) ||
        employee.email.toLowerCase().includes(query) ||
        employee.position.toLowerCase().includes(query) ||
        employee.department.toLowerCase().includes(query)
    );
});

// Create Employee - Navigate to create page
const openCreateModal = () => {
    router.visit(route('admin.employees.create'));
};

// Status helper functions
const getStatusClasses = (status) => {
    switch (status) {
        case 'active':
            return 'bg-green-100 text-green-800';
        case 'terminated':
            return 'bg-red-100 text-red-800';
        case 'inactive':
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

const getStatusIconClass = (status) => {
    switch (status) {
        case 'active':
            return 'text-green-500';
        case 'terminated':
            return 'text-red-500';
        case 'inactive':
        default:
            return 'text-gray-500';
    }
};

const getStatusLabel = (status) => {
    switch (status) {
        case 'active':
            return 'Active';
        case 'terminated':
            return 'Terminated';
        case 'inactive':
            return 'Inactive';
        default:
            return status ? status.charAt(0).toUpperCase() + status.slice(1) : 'Unknown';
    }
};

// Edit employee - Navigate to edit page with employee ID
const editEmployee = (id) => {
    router.visit(route('admin.employees.edit', id));
};



// Delete employee with confirmation modal
const deleteEmployee = (id) => {
    // Find the employee to show details in modal
    employeeToDelete.value = props.employees.find(emp => emp.id === id);
    showDeleteModal.value = true;
};

// Close delete modal
const closeDeleteModal = () => {
    showDeleteModal.value = false;
    employeeToDelete.value = null;
    if (deleteModalRef.value) {
        deleteModalRef.value.resetProcessing();
    }
};

// Confirm delete action
const confirmDelete = () => {
    if (!employeeToDelete.value) return;

    router.delete(route('admin.employees.destroy', employeeToDelete.value.id), {
        onSuccess: () => {
            closeDeleteModal();
            console.log('Employee deleted successfully');
        },
        onError: (errors) => {
            console.error('Failed to delete employee:', errors);
            alert('Failed to delete employee. Please try again.');
            if (deleteModalRef.value) {
                deleteModalRef.value.resetProcessing();
            }
        }
    });
};
</script>