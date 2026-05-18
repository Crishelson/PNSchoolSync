<button class="flex flex-col gap-2">
    <a
        wire:click="logout"
        class="flex items-center text-primary-content rounded-lg hover:bg-primary/10 transition-colors"
    >

        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
            <path d="M4 18H6V20H18V4H6V6H4V3C4 2.44772 4.44772 2 5 2H19C19.5523 2 20 2.44772 20 3V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V18ZM6 11H13V13H6V16L1 12L6 8V11Z"></path>
        </svg>

        <span class="text-sm font-medium ml-[2.5px]">
        Sair
        </span>
    </a>
</button>
