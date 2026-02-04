<template>
<Teleport to="body">
    <Transition
        enter-active-class="transition ease-out duration-200"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition ease-in duration-150"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div 
            v-if="show"
            class="fixed inset-0 z-50 overflow-y-auto"
        >
            <!-- Backdrop - click to close -->
            <div 
                class="fixed inset-0 bg-black/50 backdrop-blur-sm"
                @click="close"
            ></div>

            <!-- Modal Container -->
            <div class="flex min-h-full items-center justify-center p-4 pointer-events-none">
                <Transition
                    enter-active-class="transition ease-out duration-200"
                    enter-from-class="opacity-0 scale-95"
                    enter-to-class="opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-150"
                    leave-from-class="opacity-100 scale-100"
                    leave-to-class="opacity-0 scale-95"
                >
                    <div 
                        v-if="show"
                        class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl transform overflow-hidden max-h-[90vh] overflow-y-auto pointer-events-auto"
                    >
                        <!-- Header -->
                        <div class="sticky top-0 bg-white border-b border-gray-100 px-6 py-4 flex items-center justify-between">
                            <h3 class="text-xl font-bold text-gray-900">Create New Employee</h3>
                            <button 
                                @click="close" 
                                type="button"
                                class="text-gray-400 hover:text-gray-600 transition-colors"
                            >
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>

                        <!-- Form -->
                        <form @submit.prevent="submitForm" class="p-6">
                            <!-- Name Section -->
                            <div class="mb-6">
                                <h4 class="text-sm font-semibold text-gray-600 mb-3">Name Information</h4>
                                <div class="grid grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">First Name *</label>
                                        <input
                                            v-model="formData.first_name"
                                            type="text"
                                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow text-sm"
                                            :class="{ 'border-red-500': errors.first_name }"
                                            placeholder="John"
                                        />
                                        <p v-if="errors.first_name" class="mt-1 text-xs text-red-500">{{ errors.first_name }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Middle Name</label>
                                        <input
                                            v-model="formData.middle_name"
                                            type="text"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow text-sm"
                                            placeholder="M."
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Last Name *</label>
                                        <input
                                            v-model="formData.last_name"
                                            type="text"
                                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow text-sm"
                                            :class="{ 'border-red-500': errors.last_name }"
                                            placeholder="Doe"
                                        />
                                        <p v-if="errors.last_name" class="mt-1 text-xs text-red-500">{{ errors.last_name }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Account Details Section -->
                            <div class="mb-6">
                                <h4 class="text-sm font-semibold text-gray-600 mb-3">Account Details</h4>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Employee ID *</label>
                                        <input
                                            v-model="formData.employee_id"
                                            type="text"
                                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow text-sm"
                                            :class="{ 'border-red-500': errors.employee_id }"
                                            placeholder="EMP00001"
                                        />
                                        <p v-if="errors.employee_id" class="mt-1 text-xs text-red-500">{{ errors.employee_id }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Hire Date *</label>
                                        <input
                                            v-model="formData.hire_date"
                                            type="date"
                                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow text-sm"
                                            :class="{ 'border-red-500': errors.hire_date }"
                                        />
                                        <p v-if="errors.hire_date" class="mt-1 text-xs text-red-500">{{ errors.hire_date }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Email Section -->
                            <div class="mb-6">
                                <h4 class="text-sm font-semibold text-gray-600 mb-3">Email</h4>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Personal Email (Login) *</label>
                                        <input
                                            v-model="formData.personal_email"
                                            type="email"
                                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow text-sm"
                                            :class="{ 'border-red-500': errors.personal_email }"
                                            placeholder="john@example.com"
                                        />
                                        <p v-if="errors.personal_email" class="mt-1 text-xs text-red-500">{{ errors.personal_email }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Work Email</label>
                                        <input
                                            v-model="formData.work_email"
                                            type="email"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow text-sm"
                                            placeholder="john@company.com"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Password Section -->
                            <div class="mb-6">
                                <h4 class="text-sm font-semibold text-gray-600 mb-3">Password</h4>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Password *</label>
                                        <input
                                            v-model="formData.password"
                                            type="password"
                                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow text-sm"
                                            :class="{ 'border-red-500': errors.password }"
                                            placeholder="Min 8 characters"
                                        />
                                        <p v-if="errors.password" class="mt-1 text-xs text-red-500">{{ errors.password }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Confirm Password *</label>
                                        <input
                                            v-model="formData.password_confirmation"
                                            type="password"
                                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow text-sm"
                                            :class="{ 'border-red-500': errors.password_confirmation }"
                                            placeholder="Confirm password"
                                        />
                                        <p v-if="errors.password_confirmation" class="mt-1 text-xs text-red-500">{{ errors.password_confirmation }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Info -->
                            <div class="mb-6">
                                <h4 class="text-sm font-semibold text-gray-600 mb-3">Additional Information</h4>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Mobile Phone</label>
                                        <input
                                            v-model="formData.mobile_phone"
                                            type="tel"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow text-sm"
                                            placeholder="+63 XXX XXX XXXX"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Gender</label>
                                        <select
                                            v-model="formData.gender"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-yellow text-sm bg-white"
                                        >
                                            <option value="">-- Select --</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex gap-3 border-t border-gray-100 pt-4">
                                <button
                                    @click="close"
                                    type="button"
                                    class="flex-1 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    class="flex-1 px-4 py-2.5 bg-brand-yellow hover:bg-yellow-500 text-white font-medium rounded-lg transition-colors flex items-center justify-center gap-2"
                                >
                                    <i class="fas fa-plus"></i>
                                    Create Employee
                                </button>
                            </div>
                        </form>
                    </div>
                </Transition>
            </div>
        </div>
    </Transition>
</Teleport>

<!-- Confirmation Modal -->
<CreateEmployeeConfirmationModal
    :show="showConfirmModal"
    :employee-data="formData"
    @close="closeConfirmModal"
    @confirm="confirmCreate"
    ref="confirmModalRef"
/>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import CreateEmployeeConfirmationModal from './CreateEmployeeConfirmationModal.vue'

const props = defineProps({
    show: Boolean,
})

const emit = defineEmits(['close'])

const isSubmitting = ref(false)
const showConfirmModal = ref(false)
const confirmModalRef = ref(null)
const errors = reactive({})

const formData = reactive({
    employee_id: '',
    first_name: '',
    middle_name: '',
    last_name: '',
    hire_date: '',
    personal_email: '',
    work_email: '',
    password: '',
    password_confirmation: '',
    mobile_phone: '',
    gender: '',
})

// Client-side validation
const validateForm = () => {
    errors.employee_id = ''
    errors.first_name = ''
    errors.last_name = ''
    errors.hire_date = ''
    errors.personal_email = ''
    errors.password = ''
    errors.password_confirmation = ''

    let isValid = true

    // Employee ID validation
    if (!formData.employee_id.trim()) {
        errors.employee_id = 'Employee ID is required'
        isValid = false
    }

    // First name validation
    if (!formData.first_name.trim()) {
        errors.first_name = 'First name is required'
        isValid = false
    }

    // Last name validation
    if (!formData.last_name.trim()) {
        errors.last_name = 'Last name is required'
        isValid = false
    }

    // Hire date validation
    if (!formData.hire_date) {
        errors.hire_date = 'Hire date is required'
        isValid = false
    }

    // Email validation
    if (!formData.personal_email.trim()) {
        errors.personal_email = 'Personal email is required'
        isValid = false
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.personal_email)) {
        errors.personal_email = 'Please enter a valid email address'
        isValid = false
    }

    // Password validation
    if (!formData.password) {
        errors.password = 'Password is required'
        isValid = false
    } else if (formData.password.length < 8) {
        errors.password = 'Password must be at least 8 characters'
        isValid = false
    }

    // Confirm password validation
    if (!formData.password_confirmation) {
        errors.password_confirmation = 'Please confirm your password'
        isValid = false
    } else if (formData.password !== formData.password_confirmation) {
        errors.password_confirmation = 'Passwords do not match'
        isValid = false
    }

    return isValid
}

// Show confirmation modal after validation passes
const submitForm = () => {
    if (!validateForm()) {
        return
    }
    // Show confirmation modal
    showConfirmModal.value = true
}

// Close confirmation modal
const closeConfirmModal = () => {
    showConfirmModal.value = false
    if (confirmModalRef.value) {
        confirmModalRef.value.resetProcessing()
    }
}

// Actually submit the form after confirmation
const confirmCreate = async () => {
    isSubmitting.value = true

    try {
        const form = useForm({ ...formData })
        form.post(route('admin.employees.store'), {
            onSuccess: () => {
                showConfirmModal.value = false
                resetForm()
                emit('close')
            },
            onError: (formErrors) => {
                // Handle server-side errors
                Object.assign(errors, formErrors)
                showConfirmModal.value = false
                if (confirmModalRef.value) {
                    confirmModalRef.value.resetProcessing()
                }
            },
            onFinish: () => {
                isSubmitting.value = false
            }
        })
    } catch (error) {
        console.error('Error creating employee:', error)
        isSubmitting.value = false
        showConfirmModal.value = false
        if (confirmModalRef.value) {
            confirmModalRef.value.resetProcessing()
        }
    }
}

const resetForm = () => {
    formData.employee_id = ''
    formData.first_name = ''
    formData.middle_name = ''
    formData.last_name = ''
    formData.hire_date = ''
    formData.personal_email = ''
    formData.work_email = ''
    formData.password = ''
    formData.password_confirmation = ''
    formData.mobile_phone = ''
    formData.gender = ''
    Object.keys(errors).forEach(key => errors[key] = '')
}

const close = () => {
    resetForm()
    emit('close')
}
</script>