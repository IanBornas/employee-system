<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { ref, reactive, onMounted, onUnmounted } from 'vue';

const route = window.route;

// Receive employee data from controller
const props = defineProps({
    employee: Object,
});

// Get address if exists
const address = props.employee.address || props.employee.addresses?.[0] || {};

// Section definitions for navigation
const sections = [
    { id: 'personal', name: 'Personal Info', icon: 'fas fa-user' },
    { id: 'employment', name: 'Employment', icon: 'fas fa-briefcase' },
    { id: 'contact', name: 'Contact', icon: 'fas fa-envelope' },
    { id: 'address', name: 'Address', icon: 'fas fa-map-marker-alt' },
    { id: 'security', name: 'Security', icon: 'fas fa-lock' },
];

const activeSection = ref('personal');

// Initialize form with existing employee data
const form = useForm({
    // Personal Info
    first_name: props.employee.first_name || '',
    middle_name: props.employee.middle_name || '',
    last_name: props.employee.last_name || '',
    date_of_birth: props.employee.date_of_birth || '',
    gender: props.employee.gender || '',
    marital_status: props.employee.marital_status || '',
    nationality: props.employee.nationality || '',
    drivers_license_number: props.employee.drivers_license_number || '',
    license_expiry_date: props.employee.license_expiry_date || '',
    // Employment
    employee_id: props.employee.employee_id || '',
    hire_date: props.employee.hire_date || '',
    position: props.employee.position || '',
    department: props.employee.department || '',
    status: props.employee.status || 'active',
    // Contact
    personal_email: props.employee.personal_email || '',
    work_email: props.employee.work_email || '',
    mobile_phone: props.employee.mobile_phone || '',
    home_phone: props.employee.home_phone || '',
    work_phone: props.employee.work_phone || '',
    // Address
    street_1: address.street_1 || '',
    street_2: address.street_2 || '',
    city: address.city || '',
    state_province: address.state_province || '',
    zip_postal_code: address.zip_postal_code || address.postal_code || '',
    country: address.country || '',
    // Security
    enable_2fa: props.employee.user?.two_factor_enabled || props.employee.enable_2fa || false,
});

// Track original 2FA status to show appropriate messages
const original2FAStatus = ref(props.employee.user?.two_factor_enabled || props.employee.enable_2fa || false);

const errors = reactive({});
const isUpdating = ref(false);
const show2FAConfirmModal = ref(false);
const pending2FAChange = ref(null);

// Handle 2FA toggle with confirmation
const handle2FAChange = () => {
    // The change already happened via v-model, so we just show the appropriate message
    // The actual save happens when they click "Save Changes"
};

// Error fields by section
const sectionErrorFields = {
    personal: ['first_name', 'last_name'],
    employment: ['employee_id', 'hire_date'],
    contact: ['personal_email'],
    address: [],
    security: [],
};

// Get error count for a section
const getSectionErrors = (sectionId) => {
    const fields = sectionErrorFields[sectionId] || [];
    return fields.filter(field => form.errors[field]).length;
};

// Scroll to section
const scrollToSection = (sectionId) => {
    const element = document.getElementById(sectionId);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
        activeSection.value = sectionId;
    }
};

// Update active section based on scroll position
const handleScroll = () => {
    const scrollPosition = window.scrollY + 150;
    
    for (const section of sections) {
        const element = document.getElementById(section.id);
        if (element) {
            const { offsetTop, offsetHeight } = element;
            if (scrollPosition >= offsetTop && scrollPosition < offsetTop + offsetHeight) {
                activeSection.value = section.id;
                break;
            }
        }
    }
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});

// Submit the update form
const submitUpdateEmployee = () => {
    isUpdating.value = true;
    form.put(route('admin.employees.update', props.employee.id), {
        onSuccess: () => {
            router.visit(route('admin.employees'));
        },
        onError: (formErrors) => {
            // Scroll to first section with errors
            for (const section of sections) {
                if (getSectionErrors(section.id) > 0) {
                    scrollToSection(section.id);
                    break;
                }
            }
        },
        onFinish: () => {
            isUpdating.value = false;
        },
    });
};

// Return to employee list
const goBack = () => {
    router.visit(route('admin.employees'));
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-6xl mx-auto">
            <!-- Header with Back Button -->
            <div class="mb-6">
                <button 
                    @click="goBack"
                    class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors mb-4"
                >
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Employees</span>
                </button>
                <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                    <i class="fas fa-user-edit text-brand-yellow"></i>
                    Edit Employee
                </h1>
                <p class="text-sm text-gray-500 mt-1">Update employee information</p>
            </div>

            <!-- Main Layout with Sidebar -->
            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Left Sidebar Navigation -->
                <div class="w-full lg:w-64 shrink-0">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-6">
                        <!-- Employee Preview -->
                        <div class="p-6 flex flex-col items-center text-center border-b border-gray-100">
                            <div class="w-20 h-20 bg-brand-yellow/20 rounded-full flex items-center justify-center text-brand-yellow text-3xl mb-3">
                                <i class="fas fa-user"></i>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900">
                                {{ form.first_name }} {{ form.last_name }}
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">{{ form.employee_id }}</p>
                            <span 
                                class="mt-2 px-2 py-0.5 text-xs font-medium rounded-full"
                                :class="form.status === 'active' 
                                    ? 'bg-green-100 text-green-700' 
                                    : 'bg-gray-100 text-gray-600'"
                            >
                                {{ form.status }}
                            </span>
                        </div>

                        <!-- Navigation Menu -->
                        <nav class="py-2">
                            <button
                                v-for="section in sections"
                                :key="section.id"
                                @click="scrollToSection(section.id)"
                                class="w-full px-6 py-3 text-left text-sm font-medium transition-colors border-l-4 flex items-center gap-3"
                                :class="activeSection === section.id
                                    ? 'bg-brand-light border-brand-yellow text-brand-dark'
                                    : 'border-transparent text-gray-500 hover:bg-gray-50 hover:text-gray-700'"
                            >
                                <i :class="section.icon" class="w-4 text-center"></i>
                                <span>{{ section.name }}</span>
                                <span 
                                    v-if="getSectionErrors(section.id) > 0"
                                    class="ml-auto bg-red-100 text-red-600 text-xs px-2 py-0.5 rounded-full"
                                >
                                    {{ getSectionErrors(section.id) }}
                                </span>
                            </button>
                        </nav>

                        <!-- Quick Actions -->
                        <div class="p-4 border-t border-gray-100">
                            <button
                                @click="submitUpdateEmployee"
                                :disabled="isUpdating || form.processing"
                                class="w-full px-4 py-2.5 bg-brand-yellow text-gray-900 rounded-lg hover:bg-yellow-400 transition-colors text-sm font-medium disabled:opacity-50 flex items-center justify-center gap-2"
                            >
                                <i v-if="isUpdating || form.processing" class="fas fa-spinner fa-spin"></i>
                                <i v-else class="fas fa-save"></i>
                                <span>{{ (isUpdating || form.processing) ? 'Saving...' : 'Save Changes' }}</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Content Area -->
                <div class="flex-1">
                    <form @submit.prevent="submitUpdateEmployee" class="space-y-6">
                        <!-- Personal Information Section -->
                        <div id="personal" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                                    <i class="fas fa-user text-brand-yellow"></i>
                                    Personal Information
                                </h3>
                            </div>
                            <div class="p-6">
                                <!-- Full Name -->
                                <div class="mb-6">
                                    <label class="block text-xs font-semibold text-gray-500 mb-2">Full Name *</label>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <input
                                                v-model="form.first_name"
                                                type="text"
                                                placeholder="First Name"
                                                class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                                :class="form.errors.first_name ? 'border-red-500' : 'border-gray-200'"
                                            />
                                            <p v-if="form.errors.first_name" class="mt-1 text-xs text-red-500">{{ form.errors.first_name }}</p>
                                        </div>
                                        <div>
                                            <input
                                                v-model="form.middle_name"
                                                type="text"
                                                placeholder="Middle Name"
                                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                            />
                                        </div>
                                        <div>
                                            <input
                                                v-model="form.last_name"
                                                type="text"
                                                placeholder="Last Name"
                                                class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                                :class="form.errors.last_name ? 'border-red-500' : 'border-gray-200'"
                                            />
                                            <p v-if="form.errors.last_name" class="mt-1 text-xs text-red-500">{{ form.errors.last_name }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Date of Birth & Gender -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Date of Birth</label>
                                        <input 
                                            v-model="form.date_of_birth" 
                                            type="date"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Gender</label>
                                        <div class="flex gap-6 mt-2">
                                            <label class="flex items-center cursor-pointer">
                                                <input 
                                                    v-model="form.gender" 
                                                    type="radio" 
                                                    value="Male"
                                                    class="mr-2 text-brand-yellow focus:ring-brand-yellow"
                                                />
                                                <span class="text-sm text-gray-700">Male</span>
                                            </label>
                                            <label class="flex items-center cursor-pointer">
                                                <input 
                                                    v-model="form.gender" 
                                                    type="radio" 
                                                    value="Female"
                                                    class="mr-2 text-brand-yellow focus:ring-brand-yellow"
                                                />
                                                <span class="text-sm text-gray-700">Female</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Marital Status & Nationality -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Marital Status</label>
                                        <select 
                                            v-model="form.marital_status"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm bg-white"
                                        >
                                            <option value="">-- Select --</option>
                                            <option value="Single">Single</option>
                                            <option value="Married">Married</option>
                                            <option value="Divorced">Divorced</option>
                                            <option value="Widowed">Widowed</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Nationality</label>
                                        <select 
                                            v-model="form.nationality"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm bg-white"
                                        >
                                            <option value="">-- Select --</option>
                                            <option value="Filipino">Filipino</option>
                                            <option value="American">American</option>
                                            <option value="Chinese">Chinese</option>
                                            <option value="Japanese">Japanese</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Driver's License -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Driver's License Number</label>
                                        <input
                                            v-model="form.drivers_license_number"
                                            type="text"
                                            placeholder="License Number"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">License Expiry Date</label>
                                        <input 
                                            v-model="form.license_expiry_date" 
                                            type="date"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Employment Details Section -->
                        <div id="employment" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                                    <i class="fas fa-briefcase text-brand-yellow"></i>
                                    Employment Details
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Employee ID *</label>
                                        <input
                                            v-model="form.employee_id"
                                            type="text"
                                            placeholder="EMP00001"
                                            class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                            :class="form.errors.employee_id ? 'border-red-500' : 'border-gray-200'"
                                        />
                                        <p v-if="form.errors.employee_id" class="mt-1 text-xs text-red-500">{{ form.errors.employee_id }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Hire Date *</label>
                                        <input 
                                            v-model="form.hire_date" 
                                            type="date"
                                            class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                            :class="form.errors.hire_date ? 'border-red-500' : 'border-gray-200'"
                                        />
                                        <p v-if="form.errors.hire_date" class="mt-1 text-xs text-red-500">{{ form.errors.hire_date }}</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Position</label>
                                        <input
                                            v-model="form.position"
                                            type="text"
                                            placeholder="e.g. Software Developer"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Department</label>
                                        <select 
                                            v-model="form.department"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm bg-white"
                                        >
                                            <option value="">-- Select --</option>
                                            <option value="Engineering">Engineering</option>
                                            <option value="Human Resources">Human Resources</option>
                                            <option value="Finance">Finance</option>
                                            <option value="Marketing">Marketing</option>
                                            <option value="Operations">Operations</option>
                                            <option value="Sales">Sales</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Status *</label>
                                        <select 
                                            v-model="form.status"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm bg-white"
                                        >
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                            <option value="terminated">Terminated</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <div id="contact" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                                    <i class="fas fa-envelope text-brand-yellow"></i>
                                    Contact Information
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Personal Email *</label>
                                        <input
                                            v-model="form.personal_email"
                                            type="email"
                                            placeholder="john@example.com"
                                            class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                            :class="form.errors.personal_email ? 'border-red-500' : 'border-gray-200'"
                                        />
                                        <p v-if="form.errors.personal_email" class="mt-1 text-xs text-red-500">{{ form.errors.personal_email }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Work Email</label>
                                        <input
                                            v-model="form.work_email"
                                            type="email"
                                            placeholder="john@company.com"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Mobile Phone</label>
                                        <input
                                            v-model="form.mobile_phone"
                                            type="tel"
                                            placeholder="+63 XXX XXX XXXX"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Home Phone</label>
                                        <input
                                            v-model="form.home_phone"
                                            type="tel"
                                            placeholder="(02) XXXX XXXX"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Work Phone</label>
                                        <input
                                            v-model="form.work_phone"
                                            type="tel"
                                            placeholder="(02) XXXX XXXX"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Address Section -->
                        <div id="address" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                                    <i class="fas fa-map-marker-alt text-brand-yellow"></i>
                                    Address
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Street 1</label>
                                        <input
                                            v-model="form.street_1"
                                            type="text"
                                            placeholder="123 Main Street"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Street 2</label>
                                        <input
                                            v-model="form.street_2"
                                            type="text"
                                            placeholder="Apt, Suite, Unit, etc."
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">City</label>
                                        <input
                                            v-model="form.city"
                                            type="text"
                                            placeholder="City"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">State/Province</label>
                                        <input
                                            v-model="form.state_province"
                                            type="text"
                                            placeholder="State/Province"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Zip/Postal Code</label>
                                        <input
                                            v-model="form.zip_postal_code"
                                            type="text"
                                            placeholder="Zip/Postal Code"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm"
                                        />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-2">Country</label>
                                        <select 
                                            v-model="form.country"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-yellow focus:border-transparent transition-all text-sm bg-white"
                                        >
                                            <option value="">-- Select --</option>
                                            <option value="Philippines">Philippines</option>
                                            <option value="United States">United States</option>
                                            <option value="China">China</option>
                                            <option value="Japan">Japan</option>
                                            <option value="Singapore">Singapore</option>
                                            <option value="Malaysia">Malaysia</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account Security Section -->
                        <div id="security" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                                    <i class="fas fa-lock text-brand-yellow"></i>
                                    Account Security
                                </h3>
                            </div>
                            <div class="p-6">
                                <!-- Two-Factor Authentication -->
                                <div class="flex items-center justify-between">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700">Two-Factor Authentication</label>
                                        <p class="text-xs text-gray-500 mt-1">Require 2FA for enhanced account security</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input 
                                            type="checkbox" 
                                            v-model="form.enable_2fa" 
                                            @change="handle2FAChange"
                                            class="sr-only peer"
                                        />
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-brand-yellow/20 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-yellow"></div>
                                        <span class="ms-3 text-sm font-medium" :class="form.enable_2fa ? 'text-green-600' : 'text-gray-500'">
                                            {{ form.enable_2fa ? 'Enabled' : 'Disabled' }}
                                        </span>
                                    </label>
                                </div>
                                
                                <!-- 2FA Status Messages -->
                                <div v-if="form.enable_2fa && !original2FAStatus" class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-lg">
                                    <div class="flex items-start gap-3">
                                        <i class="fas fa-shield-alt text-amber-600 mt-0.5"></i>
                                        <div>
                                            <p class="text-sm font-medium text-amber-800">2FA will be enabled</p>
                                            <p class="text-xs text-amber-600 mt-1">The employee will need to set up an authenticator app on their next login.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div v-if="!form.enable_2fa && original2FAStatus" class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                                    <div class="flex items-start gap-3">
                                        <i class="fas fa-exclamation-triangle text-red-600 mt-0.5"></i>
                                        <div>
                                            <p class="text-sm font-medium text-red-800">2FA will be disabled</p>
                                            <p class="text-xs text-red-600 mt-1">This will reduce account security. The employee's current 2FA setup will be removed.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div v-if="form.enable_2fa && original2FAStatus" class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                                    <div class="flex items-start gap-3">
                                        <i class="fas fa-check-circle text-green-600 mt-0.5"></i>
                                        <div>
                                            <p class="text-sm font-medium text-green-800">2FA is currently active</p>
                                            <p class="text-xs text-green-600 mt-1">This employee has two-factor authentication configured.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions (Mobile) -->
                        <div class="lg:hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                            <div class="flex items-center justify-between">
                                <p class="text-xs text-red-500">* Required fields</p>
                                <div class="flex gap-3">
                                    <button
                                        type="button"
                                        @click="goBack"
                                        class="px-6 py-2.5 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-100 transition-colors text-sm font-medium"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        type="submit"
                                        :disabled="isUpdating || form.processing"
                                        class="px-6 py-2.5 bg-brand-yellow text-gray-900 rounded-lg hover:bg-yellow-400 transition-colors text-sm font-medium disabled:opacity-50 flex items-center gap-2"
                                    >
                                        <i v-if="isUpdating || form.processing" class="fas fa-spinner fa-spin"></i>
                                        <i v-else class="fas fa-save"></i>
                                        <span>Save</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
