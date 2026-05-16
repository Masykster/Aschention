import { ref, watch, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

export function useToast(duration = 4000) {
  const page = usePage();
  const visible = ref(false);
  const message = ref('');
  const type = ref('success');

  const flash = computed(() => page.props.flash);

  watch(flash, (val) => {
    if (val?.success) {
      message.value = val.success;
      type.value = 'success';
      visible.value = true;
    } else if (val?.error) {
      message.value = val.error;
      type.value = 'error';
      visible.value = true;
    }

    if (visible.value) {
      setTimeout(() => { visible.value = false; }, duration);
    }
  }, { immediate: true, deep: true });

  const dismiss = () => { visible.value = false; };

  return { visible, message, type, dismiss };
}
