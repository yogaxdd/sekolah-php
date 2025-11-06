<?php
/**
 * Event Controller
 */

require_once APP_PATH . '/models/Event.php';

class EventController {
    private $eventModel;
    
    public function __construct() {
        $this->eventModel = new Event();
    }
    
    public function index() {
        $year = intval(get('year', date('Y')));
        $month = intval(get('month', date('m')));
        
        // Get events for the month
        $events = $this->eventModel->getByMonth($year, $month);
        
        // Generate calendar data
        $calendarData = $this->generateCalendar($year, $month, $events);
        
        // Load view
        $pageTitle = 'Agenda & Event';
        require_once APP_PATH . '/views/events/index.php';
    }
    
    public function show($id) {
        $event = $this->eventModel->find($id);
        
        if (!$event) {
            http_response_code(404);
            require_once APP_PATH . '/views/errors/404.php';
            return;
        }
        
        // Load view
        $pageTitle = $event['title'];
        require_once APP_PATH . '/views/events/show.php';
    }
    
    private function generateCalendar($year, $month, $events) {
        $firstDay = mktime(0, 0, 0, $month, 1, $year);
        $daysInMonth = date('t', $firstDay);
        $dayOfWeek = date('w', $firstDay);
        
        $calendar = [];
        $eventsByDate = [];
        
        // Group events by date
        foreach ($events as $event) {
            $date = date('Y-m-d', strtotime($event['start_at']));
            if (!isset($eventsByDate[$date])) {
                $eventsByDate[$date] = [];
            }
            $eventsByDate[$date][] = $event;
        }
        
        // Build calendar array
        $week = [];
        
        // Add empty cells for days before month starts
        for ($i = 0; $i < $dayOfWeek; $i++) {
            $week[] = ['day' => '', 'events' => []];
        }
        
        // Add days of month
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
            $week[] = [
                'day' => $day,
                'date' => $date,
                'events' => $eventsByDate[$date] ?? []
            ];
            
            if (count($week) == 7) {
                $calendar[] = $week;
                $week = [];
            }
        }
        
        // Add remaining empty cells
        if (count($week) > 0) {
            while (count($week) < 7) {
                $week[] = ['day' => '', 'events' => []];
            }
            $calendar[] = $week;
        }
        
        return [
            'year' => $year,
            'month' => $month,
            'calendar' => $calendar,
            'prev_month' => $month == 1 ? 12 : $month - 1,
            'prev_year' => $month == 1 ? $year - 1 : $year,
            'next_month' => $month == 12 ? 1 : $month + 1,
            'next_year' => $month == 12 ? $year + 1 : $year
        ];
    }
}
