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
                                <div class="mx-auto w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mb-4">
                                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                                </div>
                                
                                <!-- Title -->
                                <h3 class="text-xl font-bold text-gray-900 mb-2">
                                    {{ title }}
                                </h3>
                                
                                <!-- Message -->
                                <p class="text-sm text-gray-600">
                                    {{ message }}
                                </p>

                                <!-- Employee Details (if provided) -->
                                <div v-if="employeeName" class="mt-4 p-3 bg-gray-50 rounded-lg">
                                    <p class="text-sm font-medium text-gray-900">{{ employeeName }}</p>
                                    <p v-if="employeePosition" class="text-xs text-gray-500 mt-1">{{ employeePosition }}</p>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="px-6 pb-6 flex gap-3">
                                <button
                                    @click="close"
                                    type="button"
                                    class="flex-1 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors"
                                >
                                    Cancel
                                </button>
                                <button
                                    @click="confirm"
                                    type="button"
                                    class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors flex items-center justify-center gap-2"
                                    :disabled="processing"
                                >
                                    <i v-if="!processing" class="fas fa-trash"></i>
                                    <i v-else class="fas fa-spinner fa-spin"></i>
                                    {{ processing ? 'Deleting...' : 'Delete' }}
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
import { ref } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    title: {
        type: String,
        default: 'Delete Employee'
    },
    message: {
        type: String,
        default: 'Are you sure you want to delete this employee? This action cannot be undone.'
    },
    employeeName: {
        type: String,
        default: null
    },
    employeePosition: {
        type: String,
        default: null
    }
});

const emit = defineEmits(['close', 'confirm']);

const processing = ref(false);

const close = () => {
    if (!processing.value) {
        emit('close');
    }
};

const confirm = () => {
    processing.value = true;
    emit('confirm');
};

// Reset processing state when modal is closed
const resetProcessing = () => {
    processing.value = false;
};

defineExpose({ resetProcessing });
</script>
