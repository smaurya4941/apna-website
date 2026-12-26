@props(['priority'])

<x-admin.badge :color="['High' => 'red', 'Medium' => 'amber', 'Low' => 'green'][$priority] ?? 'gray'">{{ $priority }}</x-admin.badge>
