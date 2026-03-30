<script setup lang="ts"></script>

<template>
    <div class="content bg-[#52301338] py-1 px-5 mt-2 rounded-[20px] pr-2 h-[73vh] flex flex-col justify-center overflow-hidden">
        <div class="flex items-center w-full pr-1">
            <div class="flex items-center justify-center w-11/12 h-auto mr-2 bg-[#52301300] text-[#523013] text-lg font-extrabold shrink-0">
                <div class="flex justify-center items-center h-full w-16">
                    <span class="text-lg text-center">#</span>
                </div>

                <div class="flex flex-1 px-5 mr-4 py-2 h-full items-center">
                    <slot name="headers"></slot>
                </div>
            </div>
        <div class="w-1/12"></div>
        </div>

        <div class="flex flex-col gap-0.5 overflow-y-auto flex-1">
            <slot name="content-cards"></slot>
        </div>

        <slot name="pagination"></slot>
    </div>
</template>