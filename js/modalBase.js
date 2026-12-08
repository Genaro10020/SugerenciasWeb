const ModalBase = {
  props: {
    mostrar: {
      type: Boolean,
      required: true,
    },
    titulo: {
      type: String,
      default: "",
    },
    subtitulo: {
      type: String,
      default: "",
    },
    icono: {
      type: String,
      default: "bi-window",
    },
    tamano: {
      type: String,
      default: "lg", // 'md' | 'lg' | 'xl'
    },
  },
  emits: ["cerrar"],
  watch: {
    mostrar(valor) {
      document.body.style.overflow = valor ? "hidden" : "";
    },
  },
  unmounted() {
    document.body.style.overflow = "";
  },
  template: `
    <div v-if="mostrar" class="modal-analista-overlay" @click.self="$emit('cerrar')">
      <div class="modal-analista-box" :class="'modal-analista-' + tamano">
        
        <!-- HEADER -->
        <div class="modal-analista-header">
          <div class="modal-analista-header-info">
            <span class="modal-analista-header-icon">
              <i class="bi" :class="icono"></i>
            </span>
            <div>
              <h4 class="modal-analista-title">{{ titulo }}</h4>
              <span v-if="subtitulo" class="modal-analista-subtitle">{{ subtitulo }}</span>
            </div>
          </div>

          <button type="button" class="btn-cerrar-modal-analista" @click="$emit('cerrar')" title="Cerrar">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>

        <!-- BODY -->
        <div class="modal-analista-body">
          <slot></slot>
        </div>

        <!-- FOOTER -->
        <div class="modal-analista-footer">
          <slot name="footer">
            <button type="button" class="btn-analista btn-analista-neutral btn-analista-lg" @click="$emit('cerrar')">
              Cerrar
            </button>
          </slot>
        </div>

      </div>
    </div>
  `,
};
