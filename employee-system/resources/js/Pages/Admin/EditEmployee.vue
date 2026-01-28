<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const route = window.route;

// Receive employee data from controller
const props = defineProps({
    employee: Object,
});

// Initialize form with existing employee data
const form = useForm({
    first_name: props.employee.first_name || '',
    middle_name: props.employee.middle_name || '',
    last_name: props.employee.last_name || '',
    personal_email: props.employee.personal_email || '',
    work_email: props.employee.work_email || '',
    mobile_phone: props.employee.mobile_phone || '',
    gender: props.employee.gender || '',
    position: props.employee.position || '',
    department: props.employee.department || '',
    status: props.employee.status || 'active',
});

const isUpdating = ref(false);

// Submit the update form
const submitUpdateEmployee = () => {
    isUpdating.value = true;
    // Use PUT method to update
    form.put(route('admin.employees.update', props.employee.id), {
        onSuccess: () => {
            // Redirect back to employee list
            router.visit(route('admin.employees'));
        },
        onError: () => {
            isUpdating.value = false;
        },
        onFinish: () => {
            isUpdating.value = false;
        },
    });
};

// Close modal and return to employee list
const closeEditModal = () => {
    router.visit(route('admin.employees'));
};
</script>

<template>
    <AuthenticatedLayout>
        <!-- Edit Employee Modal -->
        <div class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="closeEditModal"></div>
            <div class="relative bg-white rounded-xl shadow-2xl p-6 max-w-2xl w-full mx-4 z-10 border border-gray-100 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">Edit Employee</h3>
                    <button @click="closeEditModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form @submit.prevent="submitUpdateEmployee">
                    <!-- Name Section -->
                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-600 mb-3">Name</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">First Name *</label>
                                <input
                                    v-model="form.first_name"
                                    type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow focus:border-transparent text-sm"
                                    :class="{ 'border-red-500': form.errors.first_name }"
                                    placeholder="John"
                                />
                                <p v-if="form.errors.first_name" class="mt-1 text-xs text-red-500">{{ form.errors.first_name }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Middle Name</label>
                                <input
                                    v-model="form.middle_name"
                                    type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow focus:border-transparent text-sm"
                                    placeholder="Middle"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Last Name *</label>
                                <input
                                    v-model="form.last_name"
                                    type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow focus:border-transparent text-sm"
                                    :class="{ 'border-red-500': form.errors.last_name }"
                                    placeholder="Doe"
                                />
                                <p v-if="form.errors.last_name" class="mt-1 text-xs text-red-500">{{ form.errors.last_name }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Account Section -->
                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-600 mb-3">Contact Details</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Personal Email *</label>
                                <input
                                    v-model="form.personal_email"
                                    type="email"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow focus:border-transparent text-sm"
                                    :class="{ 'border-red-500': form.errors.personal_email }"
                                    placeholder="john@example.com"
                                />
                                <p v-if="form.errors.personal_email" class="mt-1 text-xs text-red-500">{{ form.errors.personal_email }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Work Email</label>
                                <input
                                    v-model="form.work_email"
                                    type="email"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow focus:border-transparent text-sm"
                                    :class="{ 'border-red-500': form.errors.work_email }"
                                    placeholder="john@company.com"
                                />
                                <p v-if="form.errors.work_email" class="mt-1 text-xs text-red-500">{{ form.errors.work_email }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Mobile Phone</label>
                                <input
                                    v-model="form.mobile_phone"
                                    type="tel"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow focus:border-transparent text-sm"
                                    placeholder="+63 XXX XXX XXXX"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Gender</label>
                                <select
                                    v-model="form.gender"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow focus:border-transparent text-sm bg-white"
                                >
                                    <option value="">-- Select --</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Employment Info Section -->
                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-600 mb-3">Employment Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Position</label>
                                <input
                                    v-model="form.position"
                                    type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow focus:border-transparent text-sm"
                                    placeholder="Senior Developer"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Department</label>
                                <select
                                    v-model="form.department"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow focus:border-transparent text-sm bg-white"
                                >
                                    <option value="">Select Department</option>
                                    <option value="Engineering">Engineering</option>
                                    <option value="Human Resources">Human Resources</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="Sales">Sales</option>
                                    <option value="Finance">Finance</option>
                                    <option value="Operations">Operations</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Status *</label>
                                <select
                                    v-model="form.status"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow focus:border-transparent text-sm bg-white"
                                >
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                        <button
                            type="button"
                            @click="closeEditModal"
                            class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm font-medium"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="isUpdating || form.processing"
                            class="px-4 py-2 bg-brand-yellow text-gray-900 rounded-lg hover:bg-yellow-400 transition-colors text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                        >
                            <i v-if="isUpdating || form.processing" class="fas fa-spinner fa-spin"></i>
                            <span>{{ (isUpdating || form.processing) ? 'Updating...' : 'Update Employee' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
