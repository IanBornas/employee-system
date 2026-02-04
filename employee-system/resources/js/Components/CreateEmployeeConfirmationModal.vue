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
            class="fixed inset-0 z-[60] overflow-y-auto"
            @click.self="close"
        >
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>

            <!-- Modal Container -->
            <div class="flex min-h-full items-center justify-center p-4">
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
                        class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md transform overflow-hidden"
                    >
                        <!-- Icon -->
                        <div class="px-6 pt-6 pb-4 text-center">
                            <div class="mx-auto w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center mb-4">
                                <i class="fas fa-user-plus text-yellow-600 text-2xl"></i>
                            </div>
                            
                            <!-- Title -->
                            <h3 class="text-xl font-bold text-gray-900 mb-2">
                                Confirm Employee Creation
                            </h3>
                            
                            <!-- Message -->
                            <p class="text-sm text-gray-600">
                                Are you sure you want to create this new employee account?
                            </p>

                            <!-- Employee Details Preview -->
                            <div v-if="employeeData" class="mt-4 p-4 bg-gray-50 rounded-lg text-left">
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span class="text-xs text-gray-500">Employee ID:</span>
                                        <span class="text-sm font-medium text-gray-900">{{ employeeData.employee_id }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-xs text-gray-500">Name:</span>
                                        <span class="text-sm font-medium text-gray-900">
                                            {{ employeeData.first_name }} {{ employeeData.middle_name }} {{ employeeData.last_name }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-xs text-gray-500">Email:</span>
                                        <span class="text-sm font-medium text-gray-900">{{ employeeData.personal_email }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-xs text-gray-500">Hire Date:</span>
                                        <span class="text-sm font-medium text-gray-900">{{ employeeData.hire_date }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="px-6 pb-6 flex gap-3">
                            <button
                                @click="close"
                                type="button"
                                class="flex-1 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors"
                                :disabled="processing"
                            >
                                Cancel
                            </button>
                            <button
                                @click="confirm"
                                type="button"
                                class="flex-1 px-4 py-2.5 bg-brand-yellow hover:bg-yellow-500 text-white font-medium rounded-lg transition-colors flex items-center justify-center gap-2"
                                :disabled="processing"
                            >
                                <i v-if="!processing" class="fas fa-check"></i>
                                <i v-else class="fas fa-spinner fa-spin"></i>
                                {{ processing ? 'Creating...' : 'Confirm' }}
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </div>
    </Transition>
</Teleport>
</template>

<script setup>
import { ref } from 'vue'

const props = defineProps({
    show: Boolean,
    employeeData: Object,
})

const emit = defineEmits(['close', 'confirm'])

const processing = ref(false)

const close = () => {
    if (!processing.value) {
        emit('close')
    }
}

const confirm = () => {
    processing.value = true
    emit('confirm')
}

// Reset processing state (can be called from parent)
const resetProcessing = () => {
    processing.value = false
}

defineExpose({ resetProcessing })
</script>
