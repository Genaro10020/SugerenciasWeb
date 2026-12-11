const ToastNotificacion = {
  props: {
    toasts: {
      type: Array,
      required: true,
    },
  },
  emits: ["cerrar"],
  methods: {
    obtenerIcono(tipo) {
      const iconos = {
        success: "bi-check-circle-fill",
        error: "bi-x-octagon-fill",
        warning: "bi-exclamation-triangle-fill",
        info: "bi-info-circle-fill",
      };

      return iconos[tipo] || iconos.info;
    },
    obtenerTitulo(toast) {
      if (toast.titulo) return toast.titulo;
      const titulos = {
        success: "Operación exitosa",
        error: "Ocurrió un error",
        warning: "Atención",
        info: "Aviso",
      };

      return titulos[toast.tipo] || "Notificación";
    },
  },
  template: `
    <teleport to="body">
      <div class="toast-analista-container" aria-live="polite" aria-atomic="true">
        <transition-group name="toast-slide">
          <div
            v-for="toast in toasts"
            :key="toast.id"
            class="toast-analista-card"
            :class="'toast-tipo-' + toast.tipo"
            role="alert">

            <div class="toast-analista-icon">
              <i class="bi" :class="obtenerIcono(toast.tipo)"></i>
            </div>

            <div class="toast-analista-contenido">
              <strong class="toast-analista-titulo">{{ obtenerTitulo(toast) }}</strong>
              <p class="toast-analista-mensaje">{{ toast.mensaje }}</p>
            </div>

            <button
              type="button"
              class="toast-analista-cerrar"
              title="Cerrar notificación"
              @click="$emit('cerrar', toast.id)">
              <i class="bi bi-x-lg"></i>
            </button>

            <div
              class="toast-analista-progreso"
              :style="{ animationDuration: toast.duracion + 'ms' }">
            </div>
          </div>
        </transition-group>
      </div>
    </teleport>
  `,
};
