<?php
// 2026-12-13 14:49:35

/* PHP
PHP Topic: Traits

Explanation:
Traits are a mechanism for code reuse in single inheritance languages like PHP. They allow you to compose methods from multiple sources without using inheritance, helping to avoid duplication across unrelated classes. A trait can contain properties, methods, and even abstract method declarations. When a class uses a trait, the trait’s methods become part of the class as if they were defined there. Conflicts between traits or between a trait and the class can be resolved with the `insteadof` and `as` operators.

Code example (PHP 8+):
<?php
// Define a reusable trait with common functionality
trait LoggerTrait {
    // Log a message with a timestamp
    public function log(string $message): void {
        $time = date('Y-m-d H:i:s');
        echo "[{$time}] {$message}\n";
    }

    // An abstract method that must be implemented by the using class
    abstract protected function getLogContext(): string;
}

// First class using the trait
class FileProcessor {
    use LoggerTrait;   // Incorporate the trait

    // Implement the required abstract method
    protected function getLogContext(): string {
        return 'FileProcessor';
    }

    public function process(string $filename): void {
        $this->log("Starting processing of {$filename}");
        // ... processing logic ...
        $this->log("Finished processing of {$filename}");
    }
}

// Second class also using the same trait
class ApiClient {
    use LoggerTrait;

    protected function getLogContext(): string {
        return 'ApiClient';
    }

    public function request(string $endpoint): void {
        $this->log("Sending request to {$endpoint}");
        // ... request logic ...
        $this->log("Received response from {$endpoint}");
    }
}

// Demonstration
$file = new FileProcessor();
$file->process('data.txt');

$api = new ApiClient();
$api->request('/users');
?>
*/

/* Laravel
Topic: Laravel Queues with Redis

Explanation:  
Laravel queues allow you to defer time‑consuming tasks such as sending emails, processing images, or generating reports to a background worker.  
Using Redis as the queue driver provides fast in‑memory storage and supports features like job retries and delayed execution.  
Jobs are defined as plain PHP classes that implement the ShouldQueue contract, making them easy to test and reuse.  
The queue worker is started with the artisan command and can be supervised to keep it running continuously.  
Laravel’s queue system automatically serializes job payloads, so you only need to focus on the business logic inside the handle method.

Code Example (Job definition and dispatch):

<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\ReportReady;
use Illuminate\Support\Facades\Mail;

class SendReportEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $reportId;               // ID of the generated report
    public $tries = 3;              // Number of retry attempts on failure
    public $timeout = 120;          // Maximum seconds the job may run

    // Constructor receives data needed for the job
    public function __construct(int $reportId)
    {
        $this->reportId = $reportId;
    }

    // The logic that will be executed by the queue worker
    public function handle()
    {
        // Retrieve the report data (pretend Report model exists)
        $report = \App\Models\Report::findOrFail($this->reportId);

        // Send an email with the report attached
        Mail::to($report->user->email)->send(new ReportReady($report));
    }
}

// Dispatching the job from a controller or service
use App\Jobs\SendReportEmail;

// After the report has been generated
$reportId = $newReport->id;
SendReportEmail::dispatch($reportId);   // pushes the job onto the Redis queue

// In config/queue.php ensure the default driver is set to redis
// 'default' => env('QUEUE_CONNECTION', 'redis'),

// Start the worker (run this in a supervisor or screen session)
php artisan queue:work redis --tries=3 --timeout=120   // processes jobs from the Redis queue.
*/

/* MySQL
Topic: Common Table Expressions (CTE) and Recursive Queries  

Explanation:  
CTEs let you define a temporary result set that can be referenced later in the same statement, improving query readability.  
They are introduced with the WITH clause and can be used in SELECT, INSERT, UPDATE, or DELETE operations.  
A recursive CTE contains an anchor query (the base case) and a recursive query that references the CTE itself.  
Recursive CTEs are ideal for traversing hierarchical data such as organization charts or folder trees.  
They also enable you to generate sequences or perform cumulative calculations without procedural code.  

Code example with comments:  
WITH RECURSIVE numbers AS (  
    -- Anchor member: start with number 1  
    SELECT 1 AS n  
    UNION ALL  
    -- Recursive member: add 1 to the previous number until 10 is reached  
    SELECT n + 1 FROM numbers WHERE n < 10  
)  
SELECT n FROM numbers;   -- Returns the numbers 1 through 10  
*/

/* JavaScript
Topic: Closures in JavaScript

Explanation:
A closure is created when an inner function accesses variables from an outer function that has already finished executing.  
The inner function retains a reference to the outer scope’s variables, preserving their values between calls.  
Closures enable data privacy, allowing you to expose only the functionality you want while keeping internal state hidden.  
They are commonly used for function factories, memoization, and implementing private members in objects.  
Understanding closures helps avoid common pitfalls with asynchronous code and loops.

Code example:
// Outer function that defines a private variable
function makeCounter(initialValue) {
    let count = initialValue;                // this variable is private to the closure

    // Inner function forms a closure over 'count'
    return function () {
        count++;                              // modifies the private variable
        return count;                         // returns the updated value
    };
}

// Create two independent counters
const counterA = makeCounter(0);
const counterB = makeCounter(10);

console.log(counterA()); // 1
console.log(counterA()); // 2
console.log(counterB()); // 11
console.log(counterB()); // 12

// The private 'count' variable cannot be accessed directly:
// console.log(count); // ReferenceError: count is not defined   (uncommenting this line would cause an error)
*/

/* AI
Topic: Dynamic Prompt Templates for LLMs with Python

Explanation:  
This technique builds prompt strings on the fly by inserting user‑specific variables into a reusable template. It lets developers maintain consistent style while customizing instructions for each request, improving response relevance and reducing prompt brittleness. The approach works with any LLM API that accepts a plain text prompt, such as OpenAI's chat completions endpoint. By separating template definition from variable substitution, the code stays clean and easy to test. Adding conditional sections or loops in the template further enhances flexibility for complex workflows.

Code example (Python, using OpenAI’s ChatCompletion API):
import os
import json
import openai

# Load API key from environment (replace with your own method if needed)
openai.api_key = os.getenv("OPENAI_API_KEY")

def render_prompt(template: str, **variables) -> str:
    """
    Replace placeholders in the template with values from **variables.
    Placeholders are written as {name} inside the template string.
    """
    return template.format(**variables)

def get_completion(prompt: str, model: str = "gpt-4o-mini") -> str:
    """
    Send the rendered prompt to the LLM and return the assistant's reply.
    """
    response = openai.ChatCompletion.create(
        model=model,
        messages=[{"role": "user", "content": prompt}],
        temperature=0.7,
        max_tokens=500,
    )
    return response.choices[0].message.content.strip()

# Define a reusable prompt template with placeholders
template = (
    "You are a helpful coding assistant.\n"
    "The user is working on a {project_type} project using {language}.\n"
    "They need a function that {task_description}.\n"
    "Please provide clean, well‑commented code and a brief explanation."
)

# Example variables for a specific request
variables = {
    "project_type": "data‑analysis",
    "language": "Python",
    "task_description": "reads a CSV file, filters rows where the column 'status' equals 'active', and returns the result as a Pandas DataFrame"
}

# Render the final prompt and get the LLM's answer
final_prompt = render_prompt(template, **variables)
answer = get_completion(final_prompt)

print("Prompt sent to LLM:")
print(final_prompt)
print("\nLLM response:")
print(answer)
*/

