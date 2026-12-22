<?php
// 2026-12-22 07:47:41

/* PHP
Topic: PHP Traits – Reusing Method Implementations Across Classes

Explanation:  
Traits are a mechanism for code reuse in single inheritance languages like PHP.  
A trait defines a set of methods that can be inserted into multiple classes without using inheritance.  
They help avoid duplication when different class hierarchies need the same functionality.  
If a class already has a method with the same name, the class’s method takes precedence, but conflicts can be resolved with the "insteadof" and "as" operators.  
Traits can also contain properties, but those are shared as part of the class that uses the trait.

Example:

<?php
// Define a reusable logging trait
trait Logger {
    // Log a message with a timestamp
    public function log(string $message): void {
        $time = date('Y-m-d H:i:s');
        echo "[{$time}] {$message}\n";
    }
}

// First class that needs logging capability
class User {
    use Logger;               // Insert Logger methods into User

    private $name;

    public function __construct(string $name) {
        $this->name = $name;
        $this->log("User '{$this->name}' created.");
    }

    public function changeName(string $newName): void {
        $this->log("User '{$this->name}' changing name to '{$newName}'.");
        $this->name = $newName;
    }
}

// Second class that also needs logging, but with an extra method
class Order {
    use Logger;               // Same Logger trait reused here

    private $id;

    public function __construct(int $id) {
        $this->id = $id;
        $this->log("Order #{$this->id} initialized.");
    }

    public function setStatus(string $status): void {
        $this->log("Order #{$this->id} status set to '{$status}'.");
    }
}

// Demonstration
$user = new User('Alice');
$user->changeName('Bob');

$order = new Order(123);
$order->setStatus('Processing');
?>
*/

/* Laravel
Topic: Laravel Queues with Redis

Explanation:
Laravel queues allow you to defer time‑consuming tasks (like sending emails or processing images) to a background worker, keeping HTTP requests fast.  
Redis is a fast, in‑memory data store that Laravel can use as a queue driver, providing low latency and support for multiple workers.  
To use Redis queues you configure the connection in `config/queue.php`, create a job class, and dispatch the job.  
Workers are started with the Artisan command `php artisan queue:work redis`, and they will pull jobs from the Redis list automatically.  
Using queues also gives you automatic retry handling, job failures, and the ability to monitor pending jobs via Laravel Horizon (optional).

Code Example (Job class, dispatch, and queue configuration):

// app/Jobs/SendWelcomeEmail.php
<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\WelcomeMail;
use Mail;

class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;   // The user instance to receive the email

    /**
     * Create a new job instance.
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        // Send the welcome email; this runs in the background worker
        Mail::to($this->user->email)->send(new WelcomeMail($this->user));
    }
}

// Dispatching the job from a controller or any other place
use App\Jobs\SendWelcomeEmail;

public function register(Request $request)
{
    $user = User::create($request->all());

    // The job will be placed onto the Redis queue named 'default'
    SendWelcomeEmail::dispatch($user)->onQueue('emails');

    return response()->json(['message' => 'User registered, welcome email queued.']);
}

// config/queue.php – set Redis as the default queue driver
'default' => env('QUEUE_CONNECTION', 'redis'),

'connections' => [

    'redis' => [
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => env('REDIS_QUEUE', 'default'),   // queue name
        'retry_after' => 90,
        'block_for' => null,
    ],

    // ... other connections
],

// .env – make sure Redis connection details are present
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

// Start a worker that processes the 'emails' queue
// Run this command in your terminal:
php artisan queue:work redis --queue=emails --sleep=3 --tries=3

// The worker will continuously pull jobs from the Redis list, execute the handle() method, and then remove the job.
*/

/* MySQL
Topic: Common Table Expressions (CTEs) and Recursive Queries in MySQL

Explanation:  
A Common Table Expression (CTE) is a temporary result set that can be referenced within a SELECT, INSERT, UPDATE, or DELETE statement. CTEs are defined using the WITH clause and improve query readability by allowing you to break complex logic into named subqueries. MySQL 8.0 introduced support for both non‑recursive and recursive CTEs, enabling hierarchical data traversal such as organizational charts or category trees. A recursive CTE consists of an anchor member (the base case) and a recursive member that references the CTE itself, and it terminates when the recursive member returns no rows. This feature eliminates the need for procedural code or stored procedures for many hierarchical queries.

Code example (recursive CTE that lists an employee hierarchy):

-- Sample table definition
CREATE TABLE employees (
    emp_id INT PRIMARY KEY,
    emp_name VARCHAR(50),
    manager_id INT NULL,               -- references emp_id of the manager
    FOREIGN KEY (manager_id) REFERENCES employees(emp_id)
);

-- Insert sample data
INSERT INTO employees (emp_id, emp_name, manager_id) VALUES
(1, 'Alice', NULL),    -- top‑level manager
(2, 'Bob', 1),
(3, 'Carol', 1),
(4, 'David', 2),
(5, 'Eve', 2),
(6, 'Frank', 4);

-- Recursive CTE to retrieve the full reporting chain for a given employee (e.g., employee 6)
WITH RECURSIVE hierarchy AS (
    -- Anchor member: start with the target employee
    SELECT emp_id, emp_name, manager_id, 0 AS level
    FROM employees
    WHERE emp_id = 6
    UNION ALL
    -- Recursive member: join to the manager of the current row
    SELECT e.emp_id, e.emp_name, e.manager_id, h.level + 1
    FROM employees e
    INNER JOIN hierarchy h ON e.emp_id = h.manager_id
)
SELECT emp_id, emp_name, manager_id, level
FROM hierarchy
ORDER BY level;

-- The result shows employee 6 (Frank) at level 0, his manager David at level 1, 
-- David's manager Bob at level 2, and Bob's manager Alice at level 3.
*/

/* JavaScript
Topic: Event Loop – Microtasks vs. Macrotasks

Explanation:  
The JavaScript engine runs a single thread that repeatedly processes a queue of tasks. Tasks are divided into macrotasks (e.g., setTimeout, I/O callbacks) and microtasks (e.g., Promise .then, queueMicrotask). After each macrotask finishes, the engine empties the microtask queue before moving to the next macrotask. This ordering determines when asynchronous code runs and can affect UI updates, memory usage, and program correctness. Understanding the distinction helps avoid subtle bugs such as race conditions or unexpected rendering delays.

Code Example:
// A macrotask scheduled with setTimeout
setTimeout(() => {
    console.log('macrotask: setTimeout');
}, 0);

// A microtask scheduled with a resolved Promise
Promise.resolve().then(() => {
    console.log('microtask: Promise.then');
});

// Another microtask using queueMicrotask
queueMicrotask(() => {
    console.log('microtask: queueMicrotask');
});

console.log('synchronous code');

// Expected output order:
// synchronous code
// microtask: Promise.then
// microtask: queueMicrotask
// macrotask: setTimeout

// Explanation of output:
// 1. The synchronous log runs first.
// 2. Both Promise.then and queueMicrotask are placed in the microtask queue.
// 3. The microtask queue is drained before the event loop proceeds to the next macrotask (the setTimeout callback).
*/

/* AI
Topic: Few‑Shot Prompt Engineering with OpenAI’s Completion API  

Explanation:  
Few‑shot prompting supplies the model with a handful of example input‑output pairs before the actual query, guiding its behavior without fine‑tuning. By embedding clear demonstrations in the prompt, the model can infer the desired format, style, or reasoning pattern. This technique works well for tasks like text classification, data extraction, or code generation where a consistent output schema is needed. The prompt must be concise yet explicit, and the examples should cover the edge cases you expect the model to handle. Adjusting the temperature and max_tokens parameters helps balance creativity with adherence to the demonstrated pattern.  

Code example (Python, using the openai library):  

import os  
import openai  

# Set your OpenAI API key – replace with your own or set the OPENAI_API_KEY env var  
openai.api_key = os.getenv("OPENAI_API_KEY")  

# Build a few‑shot prompt for sentiment analysis  
prompt = """\  
Sentiment analysis examples:  
Text: "I love the new phone, it's amazing!"  
Sentiment: Positive  

Text: "The movie was too long and boring."  
Sentiment: Negative  

Now classify the following text:  
Text: "The restaurant had great service but the food was mediocre."  
Sentiment:"""  

response = openai.Completion.create(  
    model="text-davinci-003",  
    prompt=prompt,  
    temperature=0,            # deterministic output  
    max_tokens=5,             # only need the label  
    top_p=1,  
    frequency_penalty=0,  
    presence_penalty=0,  
    stop=["\n"]               # stop at end of line  
)  

sentiment = response.choices[0].text.strip()  
print("Predicted sentiment:", sentiment)   # Expected output: Positive or Negative based on context.  
*/

