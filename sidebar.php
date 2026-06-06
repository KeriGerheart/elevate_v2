<div x-data="{ open: true }">
    <!-- Sidebar -->
    <aside :class="open ? 'w-64' : 'w-0'" class="transition-all duration-300 bg-white shadow h-screen fixed top-0 left-0 z-40 overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-4 py-4 border-b">
            <template x-if="open">
                <a href="<?php echo home_url('/dashboard'); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/elevate-logo.svg" class="w-32 transition-all duration-300" />
                </a>
            </template>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-4 text-sm text-darker_green" x-show="open">
            <a href="<?php echo home_url('/dashboard'); ?>" class="block hover:text-main_green">Dashboard</a>

            <!-- Members Accordion -->
            <div x-data="{ referralsOpen: false }">
                <button @click="referralsOpen = !referralsOpen" class="w-full flex justify-between items-center hover:text-main_green">
                    Members
                    <svg :class="referralsOpen ? 'rotate-180' : ''" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="referralsOpen" class="ml-4 mt-2 space-y-2" x-cloak>
                    <a href="#" class="block hover:text-main_green">Member Info</a>
                    <a href="#" class="block hover:text-main_green">Duty Roster</a>
                    <a href="#" class="block hover:text-main_green">Pending Applications</a>
                    <a href="#" class="block hover:text-main_green">Weekly Meeting List</a>
                    <a href="#" class="block hover:text-main_green">Your Attendance Stats</a>
                    <a href="#" class="block hover:text-main_green">Your Stats (Slips)</a>
                    <a href="#" class="block hover:text-main_green">Week by Week Stats</a>
                </div>
            </div>

            <!-- Forms Accordion -->
            <div x-data="{ referralsOpen: false }">
                <button @click="referralsOpen = !referralsOpen" class="w-full flex justify-between items-center hover:text-main_green">
                    Forms
                    <svg :class="referralsOpen ? 'rotate-180' : ''" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="referralsOpen" class="ml-4 mt-2 space-y-2" x-cloak>
                    <a href="#" class="block hover:text-main_green">Submit Referral</a>
                    <a href="#" class="block hover:text-main_green">Submit Closed Biz</a>
                    <a href="#" class="block hover:text-main_green">Submit Closed 121</a>
                    <a href="#" class="block hover:text-main_green">Update Credit Card</a>

                </div>
            </div>
            <!-- Forms Accordion -->
            <div x-data="{ referralsOpen: false }">
                <button @click="referralsOpen = !referralsOpen" class="w-full flex justify-between items-center hover:text-main_green">
                    Vistiors and Subs
                    <svg :class="referralsOpen ? 'rotate-180' : ''" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="referralsOpen" class="ml-4 mt-2 space-y-2" x-cloak>
                    <a href="#" class="block hover:text-main_green">Submit Referral</a>
                    <a href="#" class="block hover:text-main_green">Submit Closed Biz</a>
                    <a href="#" class="block hover:text-main_green">Submit Closed 121</a>
                    <a href="#" class="block hover:text-main_green">Update Credit Card</a>

                </div>
            </div>
            <!-- Forms Accordion -->
            <div x-data="{ referralsOpen: false }">
                <button @click="referralsOpen = !referralsOpen" class="w-full flex justify-between items-center hover:text-main_green">
                    Member Info
                    <svg :class="referralsOpen ? 'rotate-180' : ''" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="referralsOpen" class="ml-4 mt-2 space-y-2" x-cloak>
                    <a href="#" class="block hover:text-main_green">Submit Referral</a>
                    <a href="#" class="block hover:text-main_green">Submit Closed Biz</a>
                    <a href="#" class="block hover:text-main_green">Submit Closed 121</a>
                    <a href="#" class="block hover:text-main_green">Update Credit Card</a>

                </div>
            </div>
            <div x-data="{ referralsOpen: false }">
                <button @click="referralsOpen = !referralsOpen" class="w-full flex justify-between items-center hover:text-main_green">
                    Events
                    <svg :class="referralsOpen ? 'rotate-180' : ''" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="referralsOpen" class="ml-4 mt-2 space-y-2" x-cloak>
                    <a href="#" class="block hover:text-main_green">Submit Referral</a>
                    <a href="#" class="block hover:text-main_green">Submit Closed Biz</a>
                    <a href="#" class="block hover:text-main_green">Submit Closed 121</a>
                    <a href="#" class="block hover:text-main_green">Update Credit Card</a>

                </div>
            </div>
            <a href="<?php echo home_url('/dashboard'); ?>" class="block hover:text-main_green">Public Website</a>
        </nav>
    </aside>

    <!-- Toggle Button -->
    <button
        @click="open = !open"
        class="fixed top-4 z-50 bg-white border border-gray-300 rounded-full shadow p-1 hover:bg-gray-100 transition"
        :class="open ? 'left-64' : 'left-4'"
        :aria-label="open ? 'Collapse sidebar' : 'Expand sidebar'">
        <span x-show="open" class="text-xl font-bold">&lsaquo;</span>
        <span x-show="!open" class="text-xl font-bold">&rsaquo;</span>
    </button>
</div>