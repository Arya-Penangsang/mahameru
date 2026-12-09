<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends CI_Controller {
	
    public $myroles;

	function __construct() {
        parent::__construct();
        
        $this->lang->load('auth');
        $this->load->library('myrole');
        $this->load->library('session');
        $this->load->helper('validation_helper');

        if(!$this->session->is_logged_in) {
			redirect(base_url('login'));
		}

        $this->myroles = $this->myrole->asArray();
    }

    function groupAndSumByWeek($data) {
        $grouped = [];
        $currentWeek = null;
        $weekVisitSum = 0;
        $weekDownloadSum = 0;
        $weekStart = null;
        $weekEnd = null;
    
        foreach ($data as $item) {
            $date = new DateTime($item['date']);
            $weekNumber = $date->format("W") . '-' . $date->format("Y");
    
            if ($currentWeek !== $weekNumber) {
                if ($currentWeek !== null) {
                    $grouped[] = [
                        'date' => $currentWeek,
                        'start_date' => $weekStart->format('Y-m-d'),
                        'end_date' => $weekEnd->format('Y-m-d'),
                        'visit' => $weekVisitSum,
                        'download' => $weekDownloadSum,
                    ];
                }
                $currentWeek = $weekNumber;
                $weekVisitSum = 0;
                $weekDownloadSum = 0;
                $weekStart = $date;
            }
    
            $weekVisitSum += (int)$item['visit'];
            $weekDownloadSum += (int)$item['download'];
            $weekEnd = $date;
        }
    
        // Add the last week
        if ($currentWeek !== null) {
            $grouped[] = [
                'date' => $currentWeek,
                'start_date' => $weekStart->format('Y-m-d'),
                'end_date' => $weekEnd->format('Y-m-d'),
                'visit' => $weekVisitSum,
                'download' => $weekDownloadSum
            ];
        }
    
        return $grouped;
    }

    function groupAndSumByMonth($data) {
        $grouped = [];
        $currentMonth = null;
        $monthVisitSum = 0;
        $monthDownloadSum = 0;
        $monthStart = null;
        $monthEnd = null;
    
        foreach ($data as $item) {
            $date = new DateTime($item['date']);
            $monthNumber = $date->format("m") . '-' . $date->format("Y");
    
            if ($currentMonth !== $monthNumber) {
                if ($currentMonth !== null) {
                    $grouped[] = [
                        'date' => $currentMonth,
                        'start_date' => $monthStart->format('Y-m'),
                        'end_date' => $monthEnd->format('Y-m'),
                        'visit' => $monthVisitSum,
                        'download' => $monthDownloadSum,
                    ];
                }
                $currentMonth = $monthNumber;
                $monthVisitSum = 0;
                $monthDownloadSum = 0;
                $monthStart = $date;
            }
    
            $monthVisitSum += (int)$item['visit'];
            $monthDownloadSum += (int)$item['download'];
            $monthEnd = $date;
        }
    
        // Add the last month
        if ($currentMonth !== null) {
            $grouped[] = [
                'date' => $currentMonth,
                'start_date' => $monthStart->format('Y-m'),
                'end_date' => $monthEnd->format('Y-m'),
                'visit' => $monthVisitSum,
                'download' => $monthDownloadSum,
            ];
        }
    
        return $grouped;
    }

    function groupAndSumByYear($data) {
        $grouped = [];
        $currentYear = null;
        $yearVisitSum = 0;
        $yearDownloadSum = 0;
        $yearStart = null;
        $yearEnd = null;
    
        foreach ($data as $item) {
            $date = new DateTime($item['date']);
            $year = $date->format("Y");
    
            if ($currentYear !== $year) {
                if ($currentYear !== null) {
                    $grouped[] = [
                        'date' => $currentYear,
                        'start_date' => $yearStart->format('Y'),
                        'end_date' => $yearEnd->format('Y'),
                        'visit' => $yearVisitSum,
                        'download' => $yearDownloadSum
                    ];
                }
                $currentYear = $year;
                $yearVisitSum = 0;
                $yearDownloadSum = 0;
                $yearStart = $date;
            }
    
            $yearVisitSum += (int)$item['visit'];
            $yearDownloadSum += (int)$item['download'];
            $yearEnd = $date;
        }
    
        // Add the last year
        if ($currentYear !== null) {
            $grouped[] = [
                'date' => $currentYear,
                'start_date' => $yearStart->format('Y'),
                'end_date' => $yearEnd->format('Y'),
                'visit' => $yearVisitSum,
                'download' => $yearDownloadSum
            ];
        }
    
        return $grouped;
    }

    public function visitor_arsip() {
        $start_date = $this->input->get('start_date', true);
        $end_date = $this->input->get('end_date', true);
        $rentang = $this->input->get('rentang', true);

        if(!$rentang) {
            $rentang = 'harian';
        }

        if(!$end_date OR !validDate($end_date)) {
            $end_date = date('Y-m-d');
        }

        if(!$start_date OR !validDate($start_date)) {
            if($rentang == 'mingguan') {
                $start_date = date('Y-m-d', strtotime('-180 day', strtotime($end_date)));
            } elseif($rentang == 'bulanan') {
                $start_date = date('Y-m-d', strtotime('-420 day', strtotime($end_date)));
            } elseif($rentang == 'tahunan') {
                $start_date = date('Y-m-d', strtotime('-1800 day', strtotime($end_date)));
            } else {
                $start_date = date('Y-m-d', strtotime('-30 day', strtotime($end_date)));
            }
        }

        $begin = new DateTime($start_date);
        $end = new DateTime(date('Y-m-d', strtotime("+1 day", strtotime($end_date))));
        $interval = DateInterval::createFromDateString('1 day');
        $periode = new DatePeriod($begin, $interval, $end);

        $datas = $this->db->query("
            select tbl_visit.ddate as date, IFNULL(visit, 0) as visit, IFNULL(download, 0) as download from (
                select count(id) as visit, date(created_at) as ddate 
                from tbl_visitor_arsip 
                where date(created_at) >= ".$this->db->escape($start_date)." 
                and date(created_at) <= ".$this->db->escape($end_date)."
                group by date(created_at)
            ) as tbl_visit
            left join 
                (
                    select count(id) as download, date(created_at) as ddate 
                    from tbl_visitor_download 
                    where date(created_at) >= ".$this->db->escape($start_date)."
                    and date(created_at) <= ".$this->db->escape($end_date)."
                    group by date(created_at)
                ) as tbl_download
            on tbl_visit.ddate = tbl_download.ddate
        ")->result_array();

        $result = [];
        foreach ($periode as $key => $date) {
            $currentDate = $date->format('Y-m-d');
            $search = array_search($currentDate, array_column($datas, 'date'));
            if(is_int($search)) {
                array_push($result, $datas[$search]);
            } else {
                array_push($result, [
                    'date' => $currentDate,
                    'start_date' => $currentDate,
                    'end_date' => $currentDate,
                    'visit' => 0,
                    'download' => 0
                ]);
            }
        }


        if($rentang == 'mingguan') {
            $result = $this->groupAndSumByWeek($result);
        } else if($rentang == 'bulanan') {
            $result = $this->groupAndSumByMonth($result);
        } else if($rentang == 'tahunan') {
            $result = $this->groupAndSumByYear($result);
        }

        $this->load->view('dashboard/report/visitor_arsip', [
            'dates' => $result,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'rentang' => $rentang
        ]);
    }

    public function twiDigitFormat($number) {
        if($number < 10) {
            return '0'.(int)$number;
        } else {
            return $number;
        }
    }

    public function visitor_arsip_detail() {
        $start_date = $this->input->get('start_date', true);
        $end_date = $this->input->get('end_date', true);
        $rentang = $this->input->get('rentang', true);
        $page = $this->input->get('page', true);

        if(!$rentang) {
            $rentang = 'harian';
        }

        // if(!$end_date OR !validDate($end_date)) {
        //     $end_date = date('Y-m-d');
        // }

        // if(!$start_date OR !validDate($start_date)) {
        //     if($rentang == 'mingguan') {
        //         $start_date = date('Y-m-d', strtotime('-180 day', strtotime($end_date)));
        //     } elseif($rentang == 'bulanan') {
        //         $start_date = date('Y-m-d', strtotime('-420 day', strtotime($end_date)));
        //     } elseif($rentang == 'tahunan') {
        //         $start_date = date('Y-m-d', strtotime('-1800 day', strtotime($end_date)));
        //     } else {
        //         $start_date = date('Y-m-d', strtotime('-30 day', strtotime($end_date)));
        //     }
        // }

        if($rentang == 'harian' || $rentang == 'mingguan') {
            $where = "where date(tbl_visitor_arsip.created_at) >= ".$this->db->escape($start_date).
                " and date(tbl_visitor_arsip.created_at) <= ".$this->db->escape($end_date);
        } else if($rentang == 'bulanan') {
            $year = explode('-', $start_date)[0];
            $month = explode('-', $start_date)[1];
            

            if($month == '12') {
                $nextMonth = '01';
                $nextYear = $year +1;
            } else {
                $nextMonth = $month +1;
                $nextYear = $year;
            }
            
            $where = "where date(tbl_visitor_arsip.created_at) >= ".$this->db->escape($year.'-'.$month.'-01').
                " and date(tbl_visitor_arsip.created_at) < ".$this->db->escape($nextYear.'-'.$nextMonth.'-01');

            if(!$start_date OR !validDate($start_date)) {
                $start_date = $year.'-'.$this->twiDigitFormat($month).'-01';
            }

            if(!$end_date OR !validDate($end_date)) {
                $end_date = $nextYear.'-'.$this->twiDigitFormat($nextMonth).'-01';
            }
        } else if($rentang == 'tahunan') {
            $year = $start_date;
            $where = "where date(tbl_visitor_arsip.created_at) >= ".$this->db->escape($year.'-01-01').
                " and date(tbl_visitor_arsip.created_at) < ".$this->db->escape($year.'-12-31');
        }

        $visits = $this->db->query("
            select 
                tbl_visitor_arsip.id as id, 
                date(tbl_visitor_arsip.created_at) as date,
                tbl_visitor.id as visitor_id, 
                tbl_visitor.nama as nama,
                tbl_arsip.id as arsip_id,
                tbl_arsip.nomor as nomor_arsip
            from tbl_visitor_arsip
            left join tbl_visitor on tbl_visitor.id = tbl_visitor_arsip.visitor_id
            left join tbl_arsip on tbl_arsip.id = tbl_visitor_arsip.arsip_id ".$where
        )->result_array();

        if($rentang == 'harian') {
            $where = "where date(tbl_visitor_download.created_at) = ".$this->db->escape($start_date);
        } else if($rentang == 'mingguan') {
            $where = "where date(tbl_visitor_download.created_at) >= ".$this->db->escape($start_date).
                " and date(tbl_visitor_download.created_at) <= ".$this->db->escape($end_date);
        } else if($rentang == 'bulanan') {
            $year = explode('-', $start_date)[0];
            $month = explode('-', $start_date)[1];

            if($month == '12') {
                $nextMonth = '01';
                $nextYear = $year +1;
            } else {
                $nextMonth = $month +1;
                $nextYear = $year;
            }
            
            $where = "where date(tbl_visitor_download.created_at) >= ".$this->db->escape($year.'-'.$month.'-01').
                " and date(tbl_visitor_download.created_at) < ".$this->db->escape($nextYear.'-'.$nextMonth.'-01');
        } else if($rentang == 'tahunan') {
            $year = $start_date;
            $where = "where date(tbl_visitor_download.created_at) >= ".$this->db->escape($year.'-01-01').
                " and date(tbl_visitor_download.created_at) < ".$this->db->escape($year.'-12-31');
        }

        $downloads = $this->db->query("
            select 
                tbl_visitor_download.id as id, 
                date(tbl_visitor_download.created_at) as date,
                tbl_visitor.id as visitor_id, 
                tbl_visitor.nama as nama,
                tbl_arsip.id as arsip_id,
                tbl_arsip.nomor as nomor_arsip
            from tbl_visitor_download
            left join tbl_visitor on tbl_visitor.id = tbl_visitor_download.visitor_id
            left join tbl_arsip on tbl_arsip.id = tbl_visitor_download.arsip_id ".$where
        )->result_array();

        $this->load->view('dashboard/report/visitor_arsip_per_date', [
            'visits' => $visits,
            'downloads' => $downloads,
            'page' => $page,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'rentang' => $rentang
        ]);
    }
}