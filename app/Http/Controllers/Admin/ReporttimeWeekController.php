<?php
namespace App\Http\Controllers\Admin;

use App\Exports\ExportReportTimeWeek;
use App\Http\Controllers\Controller;
use App\Models\ReporttimeWeek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Facades\Excel;

class ReporttimeWeekController extends Controller
{
    /**
     * Display a listing of the reporttime data.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Return the view - data will be fetched from API in the view
        return view('admin.reporttime-week.list');
    }

    /**
     * Fetch data from the external API
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function fetchApiData(Request $request)
    {
        try {
            // Get report_id from request, default to 216 if not provided
            $reportId = $request->input('report_id', '220');

            // Try to use the configuration value first, fall back to hardcoded URL if not available
            $baseUrl = config('services.service_site.base_url');
            $apiUrl  = $baseUrl
            ? $baseUrl . '/reporttime/index.php?type=list_task&report_id=' . $reportId
            : 'https://servicesites.b2bdev.com.au/reporttime/index.php?type=list_task&report_id=' . $reportId;

            // Make a request to the external API with increased timeout and SSL verification disabled
            // this code don't work:$response = Http::get(config('services.service_site.base_url') . '/reporttime/?type=list_report');
            // This code to get data from api.

            $response = Http::timeout(30)
                ->withoutVerifying() // Disable SSL certificate verification
                ->get($apiUrl);
            // Check if the request was successful
            if ($response->successful()) {
                //duyệt data trả về từ response
                $data = $response->json();
               // dd($data['info']['id']);   //220   
                //response  dạng ['tasks' => [...]], thì:
                if (isset($data['tasks']) && is_array($data['tasks'])) {
                    foreach ($data['tasks'] as &$task) {
                        // Truy vấn DB lấy spenttime_adjustment theo task_id và username
                        $spenttimeAdjustment = ReporttimeWeek::where('task_id', $task['task_id'])
                            ->where('username', $task['username'])
                            ->where('report_week_id', $data['info']['id'])
                            ->value('spenttime_adjustment');
                        $task['spenttime_adjustment'] = $spenttimeAdjustment;
                    }
                }
                // Trả lại response đã bổ sung
               // dd($data);
              // dd($response->json());
                //return response()->json($response->json());   
                return response()->json($data);
            } else {
                // Log the error for debugging
                \Log::error('API request failed: ' . $response->status() . ' - ' . $response->body());
                // Return error message
                return response()->json("API data don't loaded, try again", 500);
            }
        } catch (\Exception $e) {
            // Log the exception for debugging
            \Log::error('Exception when fetching API data: ' . $e->getMessage());
            // Return error message
            return response()->json("API data don't loaded, try again", 500);
        }
    }

    /**
     * Fetch data from the external API
     *
     * @return \Illuminate\Http\Response
     */
    public function fetchApiDataWeek()
    {
        try {
            // Try to use the configuration value first, fall back to hardcoded URL if not available
            $baseUrl = config('services.service_site.base_url');
            $apiUrl  = $baseUrl ? $baseUrl . '/reporttime/?type=list_report' : 'https://servicesites.b2bdev.com.au/reporttime/?type=list_report';

            // Make a request to the external API with increased timeout and SSL verification disabled
            $response = Http::timeout(30)
                ->withoutVerifying() // Disable SSL certificate verification
                ->get($apiUrl);
            //dd( $response);
            // Check if the request was successful
            if ($response->successful()) {
                return response()->json($response->json());
            } else {
                // Log the error for debugging
                \Log::error('API request failed: ' . $response->status() . ' - ' . $response->body());
                // Return error message
                return response()->json("API data don't loaded, try again", 500);
            }
        } catch (\Exception $e) {
            // Log the exception for debugging
            \Log::error('Exception when fetching API data: ' . $e->getMessage());
            // Return error message
            return response()->json("API data don't loaded, try again", 500);
        }
    }

    /**
     * Get sample data for fallback
     *
     * @return array
     */
    private function getSampleData()
    {
        return [
            [
                'id'         => 1,
                'break_time' => '2025-05-20',
                'task_id'    => 'TASK-001',
                'task_name'  => 'Website Development',
                'status'     => 'In Progress',
                'username'   => 'john.doe',
                'total_time' => '40h',
                'user_time'  => '32h',
                'spent_time' => '28h',
                'rate'       => '85%',
                'adjustment' => '2h',
            ],
            [
                'id'         => 2,
                'break_time' => '2025-05-21',
                'task_id'    => 'TASK-002',
                'task_name'  => 'Database Optimization',
                'status'     => 'Completed',
                'username'   => 'jane.smith',
                'total_time' => '24h',
                'user_time'  => '20h',
                'spent_time' => '22h',
                'rate'       => '92%',
                'adjustment' => '0h',
            ],
            [
                'id'         => 3,
                'break_time' => '2025-05-22',
                'task_id'    => 'TASK-003',
                'task_name'  => 'API Integration',
                'status'     => 'Pending',
                'username'   => 'mike.johnson',
                'total_time' => '16h',
                'user_time'  => '12h',
                'spent_time' => '10h',
                'rate'       => '78%',
                'adjustment' => '1h',
            ],
        ];
    }

    /**
     * Delete selected records
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deleteAll(Request $request)
    {
        // This method is just a placeholder for the delete functionality
        // Since we're fetching data from an external API, we don't actually delete anything
        return response()->json("Operation not supported for external API data");
    }

    public function export(Request $request)
    {
        $weekId   = $request->input('week');      // e.g. 218
        $weekText = $request->input('week_text'); // e.g. "May.W4(25.May - 31.May) - 2025"
                                                  //return "123";
        try {
            // API return JSON rồi render file Excel
            // $reportId = 218;
            $baseUrl = config('services.service_site.base_url');
            $apiUrl  = $baseUrl
            ? $baseUrl . '/reporttime/index.php?type=list_task&report_id=' . $weekId
            : 'https://servicesites.b2bdev.com.au/reporttime/index.php?type=list_task&report_id=' . $weekId;

            $response = Http::timeout(30)
                ->withoutVerifying() // Disable SSL certificate verification
                ->get($apiUrl);

            // Check if the request was successful
            if ($response->successful()) {
                                            // return response()->json($response->json());
                                            // $data = $response->json();
                $data = $response['tasks']; // get data task
                if ($weekText) {
                    return Excel::download(new ExportReportTimeWeek($data), $weekText . '.xlsx');
                } else {
                    return Excel::download(new ExportReportTimeWeek($data), 'Report_week.xlsx');
                }

            }
            \Session::flash('success', 'Download successfully.');
        } catch (\Exception $exception) {
            \Session::flash('error', $exception->getMessage());
        }
        return back();
    }
    //save report
    public function saveReportTime(Request $request)
    {
        try {

            //$weekId = $request->input('week_id');
            $rows = $request->input('rows');
            \Log::info('Raw request data 444:', $rows);

            if (! $rows || ! is_array($rows)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No rows to save or invalid format.',
                ]);
            }
            // dd($rows);

            foreach ($rows as $row) {

                if (! is_array($row) || ! isset($row['task_id'], $row['username'])) {
                    \Log::error('Invalid row format:', [$row]);
                    continue;
                }
                \Log::info('Raw request data in for each:', $rows);
                ReporttimeWeek::updateOrCreate_report($row);
            }

            return response()->json(['success' => true, 'message' => 'Report time saved successfully.']);
        } catch (\Exception $e) {
            \Log::error('Save error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

}
