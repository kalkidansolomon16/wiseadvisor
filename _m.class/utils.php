<?php
class UTILS
{
	function timeElapsed($datetime, $full = false)
	{
	    $now = new DateTime;
	    $ago = new DateTime($datetime);
	    $diff = $now->diff($ago);

	    // Calculate weeks without attaching it to $diff
	    $weeks = floor($diff->d / 7);
	    $days = $diff->d % 7;

	    $string = [
	        'y' => $diff->y,
	        'm' => $diff->m,
	        'w' => $weeks,
	        'd' => $days,
	        'h' => $diff->h,
	        'i' => $diff->i,
	        's' => $diff->s,
	    ];

	    $output = [];
	    foreach ($string as $k => $v) {
	        if ($v) {
	            $unit = match($k) {
	                'y' => 'year',
	                'm' => 'month',
	                'w' => 'week',
	                'd' => 'day',
	                'h' => 'hour',
	                'i' => 'minute',
	                's' => 'second',
	            };
	            $output[] = $v . ' ' . $unit . ($v > 1 ? 's' : '');
	        }
	    }

	    if (!$full) $output = array_slice($output, 0, 1);
	    return $output ? implode(', ', $output) . ' ago' : 'just now';
	}
	function timeLeft($deadlineDate)
	{
	    $now = new DateTime();
	    $deadline = new DateTime($deadlineDate);

	    if ($deadline < $now)
	    {
	        return 'Deadline passed';
	    }

	    $diff = $now->diff($deadline);
	    $daysLeft = (int)$diff->days;

	    if ($daysLeft >= 7)
	    {
	        $weeks = floor($daysLeft / 7);
	        $days = $daysLeft % 7;

	        $result = $weeks . ' week' . ($weeks > 1 ? 's' : '');

	        if ($days > 0) {
	            $result .= ' and ' . $days . ' day' . ($days > 1 ? 's' : '');
	        }

	        $result .= ' left';
	        return $result;

	    }
	    elseif ($daysLeft > 0)
	    {
	        return $daysLeft . ' day' . ($daysLeft > 1 ? 's' : '') . ' left';
	    }
	    else
	    {
	        return 'Today is the deadline';
	    }
	}

	function log_telegram_response($post_id, $result) {
    $data = json_decode($result, true);
    //$log_file = __DIR__ . '/telegram_send_log.txt'; // log file in same directory
    $log_file = '../Logs/telegram_send_log.txt'; // log file in same directory

    $log_entry = "[" . date("Y-m-d H:i:s") . "] Post ID: $post_id - ";

    if ($data && isset($data['ok']) && $data['ok'] === true && isset($data['result']['message_id']))
    {
        $message_id = $data['result']['message_id'];
        $log_entry .= "SUCCESS. Message ID: $message_id\n";
    }
    else
    {
        $error_code = isset($data['error_code']) ? $data['error_code'] : 'Unknown';
        $error_message = isset($data['description']) ? $data['description'] : 'No description available';
        $log_entry .= "FAILED. Error Code: $error_code. Message: $error_message\n";
    }

    // Append to log file
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

}
?>