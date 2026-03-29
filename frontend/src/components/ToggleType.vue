<script setup lang="ts">
import { ref ,watch} from 'vue';
const props = defineProps<{
    type: string,
    selected: string
}>();

const emit = defineEmits<{
    (e: 'selected', type: string): void
}>();
const style = ref<string>('no-selected');
/*
const style= computed(()=>{
    return props.type === props.selected ? "selected" : "no-selected";
})
*/

watch(()=>props.selected,()=>{
    if(props.type == props.selected){
        style.value ="selected";
     }else{
         style.value = "no-selected";
     }
});

if(props.type == props.selected){
     style.value ="selected";
}else{
    style.value = "no-selected";
}

</script>

<template>
    <div :class="['wrapper-toggle', style]" @click="emit('selected', props.type)">
        <div :class="['circle', props.type.replaceAll(' ', '-').toLowerCase()]"></div>
       <p :class="['type']"> {{props.type}}</p>
    </div>
</template>

<style scoped>

    .wrapper-toggle{
        cursor: pointer;
        border: 2px solid #D7CCC8;
        padding: 3px;
        border-radius: 5px;
        display: flex;
    }
    .agendadas{
        background-color: orange;
        color: #523013;
    }
    .completadas{
        background-color: green;
        color: #523013;
    }
    .canceladas{
        background-color: red;
        color: #523013; 
    }
    .en-proceso{
        background-color: blue;
        color: #523013;
    }
    .no-selected:hover{
        background-color: #E0D0C6;
    }
    .circle{
        width: 10px;
        height: 10px;
        border-radius: 50%;
        align-self: center;
    }
    .selected{
        color: #583500;
        background-color: #C9BAB0;
}
</style>