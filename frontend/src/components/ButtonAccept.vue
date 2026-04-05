<script setup lang="ts">



const props = defineProps<{
    message:string,
    state?:string,
    id:number
}>();

const emit = defineEmits<{
    (e:'modal',state:string|undefined):void
}>()

</script>

<template >
    <!--<div class="modal2" @click.self="$emit('close')">
       <div class="wrapper-modal">
        <p> hohola como la</p>
       </div>
    </div>-->
    <button type="button" 
    class="btn-style px-5 py-2 rounded-md bg-[#fcf7f2] text-[#812c8f] font-extrabold hover:bg-[#812c8f] hover:text-[#fcf7f2] hover-scale-105 cursor-pointer" 
    @click.stop="emit('modal',state)">
        {{props.message}}
    </button>
</template>
