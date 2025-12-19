<aside class="sidebar fixed left-0 top-0 h-full w-64 bg-gray-900 text-white pt-20 px-4 overflow-y-auto z-50">
    <nav class="mt-8">
        <ul class="space-y-2">
            <li>
                <a href="{{ route('admin.fields.index') }}"
                   class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.fields.*') ? 'bg-gray-800' : '' }}">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Manage Form Fields</span>
                </a>
            </li>
            <li>
                <a href="/contact-form" target="_blank"
                   class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    <span>View Public Form</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.contacts.index') }}"
                class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.contacts.*') ? 'bg-gray-800' : '' }}">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Manage Contacts</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

<div class="pt-20"></div>