<?php

/**
 * Configuração própria do FitFlow OS.
 *
 * Regras do algoritmo do plano do dia (PlanGenerator).
 * Os valores marcados com "pending_nutritionist" são PROVISÓRIOS:
 * ainda têm de ser validados com a nutricionista e não devem ser
 * apresentados ao utilizador como recomendação clínica.
 */
return [

    'plan' => [

        // Horário de sono usado quando o utilizador não definiu um (configurável).
        'default_sleep' => [
            'start' => '23:00',
            'end' => '07:00',
        ],

        'meals' => [
            // Minutos depois de acordar até ao pequeno-almoço.
            'breakfast_after_wake_minutes' => 60,          // pending_nutritionist
            // Intervalo entre refeições principais (em minutos).
            'min_interval_minutes' => 180,                 // pending_nutritionist
            'max_interval_minutes' => 240,                 // pending_nutritionist
            // Acima deste intervalo é acrescentado um lanche.
            'snack_when_gap_over_minutes' => 240,          // pending_nutritionist
            // Duração de cada bloco de refeição no plano.
            'meal_duration_minutes' => 30,
            'snack_duration_minutes' => 15,
        ],

        'water' => [
            // De quanto em quanto tempo aparece um lembrete de água.
            'reminder_every_minutes' => 120,               // pending_nutritionist
            // Meta diária sugerida em mililitros; o utilizador pode alterar.
            // Referência: EFSA (2010), valores de referência para a água.
            'default_daily_goal_ml' => 2000,               // pending_nutritionist
        ],

        'exercise' => [
            // Referência: OMS (2020), 150 a 300 minutos de atividade moderada por semana.
            'duration_minutes' => 30,
            'days_per_week' => 5,
            // Tamanho mínimo do período livre para caber o exercício.
            'min_free_slot_minutes' => 45,
            // Distâncias mínimas a uma refeição principal e à hora de dormir.
            'not_after_meal_minutes' => 60,                // pending_nutritionist
            'not_before_sleep_minutes' => 120,             // pending_nutritionist
        ],

        // Quantos minutos antes de cada bloco é enviado o lembrete.
        'reminder_before_minutes' => 10,
    ],

    // Endereço da aplicação React, para onde o login com Google redireciona.
    'frontend_url' => env('FRONTEND_URL', 'http://localhost:5173'),
];