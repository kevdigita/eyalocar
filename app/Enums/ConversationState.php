<?php

namespace App\Enums;

enum ConversationState: string
{
    case INITIAL = 'initial';
    case MAIN_MENU = 'main_menu';

    // Véhicules
    case VEHICLE_MENU = 'vehicle_menu';
    case VEHICLE_CATEGORY = 'vehicle_category';
    case VEHICLE_YEAR = 'vehicle_year';
    case VEHICLE_DAYS = 'vehicle_days';
    case VEHICLE_BUDGET = 'vehicle_budget';

    // Chauffeur
    case DRIVER_MENU = 'driver_menu';
    case DRIVER_LICENSE = 'driver_license';
    case DRIVER_AGE = 'driver_age';

    // Guide touristique
    case GUIDE_MENU = 'guide_menu';
    case GUIDE_LOCATION = 'guide_location';
    case GUIDE_LANGUAGE = 'guide_language';

    // Gestion de flotte
    case FLEET_MENU = 'fleet_menu';
    case FLEET_EMAIL = 'fleet_email';
    case FLEET_PHONE = 'fleet_phone';

    // Prise en charge
    case PICKUP_LOCATION = 'pickup_location';
    case PICKUP_CLIENT_TYPE = 'pickup_client_type';

    // Agent
    case AGENT_REQUEST = 'agent_request';

    case COMPLETED = 'completed';
}
