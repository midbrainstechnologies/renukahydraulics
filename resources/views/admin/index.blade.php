<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- {{ __("You're logged in!") }} -->

                    <style>
                        tr th{
                            padding: 0px 100px;
                        }
                        tr td{
                            text-align: center;
                            padding: 0px 100px;
                        }
                    </style>
                    <table>
                        <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>email</th>
                        </tr>

                        <tr>
                            <td>8000</td>
                            <td>20</td>
                        </tr>

                        <tr>
                            <td>8001</td>
                            <td>40</td>
                        </tr>
                        
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
