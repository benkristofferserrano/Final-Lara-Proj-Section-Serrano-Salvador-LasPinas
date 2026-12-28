<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="min-h-screen bg-orange-50 py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    Welcome to the Admin Dashboard!
                </h1>
                <p class="mt-2 text-gray-600">
                    Manage your student organization activities and information.
                </p>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white p-6 rounded-xl shadow-sm border border-orange-100">
                    <p class="text-gray-500 text-sm">Announcements</p>
                    <h3 class="text-3xl font-bold text-orange-600 mt-2">0</h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-orange-100">
                    <p class="text-gray-500 text-sm">Upcoming Events</p>
                    <h3 class="text-3xl font-bold text-orange-600 mt-2">0</h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-orange-100">
                    <p class="text-gray-500 text-sm">Projects</p>
                    <h3 class="text-3xl font-bold text-orange-600 mt-2">0</h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-orange-100">
                    <p class="text-gray-500 text-sm">Feedback Submissions</p>
                    <h3 class="text-3xl font-bold text-orange-600 mt-2">0</h3>
                </div>

            </div>

            <!-- Quick Access -->
            <div class="mt-10 bg-white p-8 rounded-xl shadow-sm border border-orange-100">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    Quick Access
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="p-4 bg-orange-50 rounded-lg">
                        <h4 class="font-semibold text-gray-800">Announcements</h4>
                        <p class="text-sm text-gray-600 mt-1">Manage organization announcements.</p>
                    </div>

                    <div class="p-4 bg-orange-50 rounded-lg">
                        <h4 class="font-semibold text-gray-800">Events & Activities</h4>
                        <p class="text-sm text-gray-600 mt-1">Organize upcoming activities.</p>
                    </div>

                    <div class="p-4 bg-orange-50 rounded-lg">
                        <h4 class="font-semibold text-gray-800">Projects</h4>
                        <p class="text-sm text-gray-600 mt-1">Track organization projects.</p>
                    </div>

                    <div class="p-4 bg-orange-50 rounded-lg">
                        <h4 class="font-semibold text-gray-800">Lost & Found</h4>
                        <p class="text-sm text-gray-600 mt-1">Manage reported lost and found items.</p>
                    </div>

                    <div class="p-4 bg-orange-50 rounded-lg">
                        <h4 class="font-semibold text-gray-800">Feedback & Grievances</h4>
                        <p class="text-sm text-gray-600 mt-1">Review submitted feedback.</p>
                    </div>

                    <div class="p-4 bg-orange-50 rounded-lg">
                        <h4 class="font-semibold text-gray-800">User Management</h4>
                        <p class="text-sm text-gray-600 mt-1">Manage system accounts.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
