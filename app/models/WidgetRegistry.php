<?php

/**
 * Registro central de widgets disponibles para el Dashboard.
 * Cada widget tiene metadatos + ruta al partial que lo renderiza.
 */
class WidgetRegistry
{
    public static function all(): array
    {
        return [
            'summary' => [
                'title'        => 'Resumen del día',
                'icon'         => '☀️',
                'description'  => 'Estadísticas globales de tu día',
                'default_size' => 'wide',
            ],
            'priority_tasks' => [
                'title'        => 'Tareas prioritarias',
                'icon'         => '🔥',
                'description'  => 'Tareas urgentes y de alta prioridad',
                'default_size' => 'medium',
            ],
            'habits_today' => [
                'title'        => 'Hábitos de hoy',
                'icon'         => '💪',
                'description'  => 'Marca tus hábitos del día',
                'default_size' => 'medium',
            ],
            'goals_progress' => [
                'title'        => 'Progreso de metas',
                'icon'         => '🎯',
                'description'  => 'Avance de tus objetivos activos',
                'default_size' => 'medium',
            ],
            'calendar' => [
                'title'        => 'Calendario rápido',
                'icon'         => '📅',
                'description'  => 'Vista mensual del mes en curso',
                'default_size' => 'medium',
            ],
            'finance' => [
                'title'        => 'Finanzas rápidas',
                'icon'         => '💰',
                'description'  => 'Balance del mes actual',
                'default_size' => 'small',
            ],
            'recent_notes' => [
                'title'        => 'Últimas notas',
                'icon'         => '📝',
                'description'  => 'Notas editadas recientemente',
                'default_size' => 'medium',
            ],
            'activity' => [
                'title'        => 'Actividad reciente',
                'icon'         => '📊',
                'description'  => 'Log de tus acciones',
                'default_size' => 'medium',
            ],
            'pomodoro' => [
                'title'        => 'Pomodoro',
                'icon'         => '🍅',
                'description'  => 'Timer de productividad 25/5',
                'default_size' => 'small',
            ],
            'quote' => [
                'title'        => 'Frase del día',
                'icon'         => '💭',
                'description'  => 'Inspiración diaria',
                'default_size' => 'medium',
            ],
            'clock' => [
                'title'        => 'Reloj',
                'icon'         => '🕐',
                'description'  => 'Hora actual',
                'default_size' => 'small',
            ],
            'weather' => [
                'title'        => 'Clima',
                'icon'         => '🌤️',
                'description'  => 'Tiempo actual en tu ciudad',
                'default_size' => 'small',
            ],
            'spotify' => [
                'title'        => 'Spotify',
                'icon'         => '🎵',
                'description'  => 'Embed de playlist o álbum',
                'default_size' => 'medium',
            ],
            'weekly_stats' => [
                'title'        => 'Estadísticas semanales',
                'icon'         => '📈',
                'description'  => 'Productividad de los últimos 7 días',
                'default_size' => 'wide',
            ],
        ];
    }

    public static function defaults(): array
    {
        // Widgets activos por defecto al crear un usuario nuevo
        return [
            'summary',
            'priority_tasks',
            'habits_today',
            'goals_progress',
            'finance',
            'calendar',
            'recent_notes',
            'activity',
        ];
    }

    public static function has(string $key): bool
    {
        return isset(self::all()[$key]);
    }
}
