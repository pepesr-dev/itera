<script setup>
//Eventos que este componente puede enviar
const emit = defineEmits(['confirm', 'cancel']);
</script>

<template>
    //Permite cancelar el evento al pulsar fuera de la ventana
    <section @click.self="emit('cancel')"
        class="fixed inset-0 bg-black/60 z-[60] flex items-center justify-center p-4 backdrop-blur-sm">

        <article class=" text-center bg-color-primary p-6 rounded-2xl max-w-md w-full shadow-xl space-y-4">
            <h1>¿Estás seguro?</h1>
            <p>Si elimina este pin, desaparecerá para siempre y nadie podrá verlo aunque lo haya guardado.</p>
            <div class="flex gap-2 justify-center">

                <button type="button" @click="emit('cancel')"
                    class="hover:brightness-90 p-2 bg-color-tertiary rounded transition-all">Cancelar</button>
                <button type="button" @click="emit('confirm')" class="hover:brightness-90 p-2 bg-color-accent rounded font-bold text-white
                    transition-all">Confirmar</button>
            </div>
        </article>
    </section>
</template>