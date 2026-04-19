<?php

use Livewire\Component;

new class extends Component {
    public string $title = '';
}

?>

<div>
    <native:bottom-nav>
        <native:bottom-nav-item
            id="home"
            label="{{ __('Home') }}"
            url="{{ route('home') }}"
            icon="{{ \Native\Mobile\Facades\System::isIos() ? 'house' : 'home' }}"
            :active="request()->routeIs('home')"
        />
        <native:bottom-nav-item
            id="people"
            label="{{ __('Persone') }}"
            url="{{ route('people.index') }}"
            icon="{{ \Native\Mobile\Facades\System::isIos() ? 'person.2.fill' : 'group' }}"
            :active="request()->routeIs('people.index') || request()->routeIs('person.*')"
        />
        <native:bottom-nav-item
            id="milestones"
            label="{{ __('Milestones') }}"
            url="{{ route('milestones.index') }}"
            icon="{{ \Native\Mobile\Facades\System::isIos() ? 'star' : 'star' }}"
            :active="request()->routeIs('milestones.index')"
        />
        <native:bottom-nav-item
            id="settings"
            label="{{ __('Impostazioni') }}"
            url="{{ route('settings') }}"
            icon="{{ \Native\Mobile\Facades\System::isIos() ? 'gear' : 'settings' }}"
            :active="request()->routeIs('settings')"
        />
    </native:bottom-nav>
</div>
