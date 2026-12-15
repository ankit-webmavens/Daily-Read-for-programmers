<?php
// 2026-12-15 20:44:23

/* PHP
Topic: Using Prepared Statements with PDO for Secure Database Access  

Explanation:  
Prepared statements separate SQL code from user‑supplied data, preventing SQL injection attacks. PDO (PHP Data Objects) provides a consistent API for many database systems, allowing you to prepare a query once and execute it multiple times with different parameters. When a statement is prepared, the database parses and compiles it, then you bind values to placeholders at execution time. This approach also improves performance for repeated queries. Using named or positional placeholders makes the code more readable and easier to maintain.

Code example (PHP):
<?php
// Create a PDO connection (replace DSN, username, password with real values)
$dsn = 'mysql:host=localhost;dbname=sample_db;charset=utf8mb4';
$username = 'db_user';
$password = 'secret';
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch results as associative arrays
];
$pdo = new PDO($dsn, $username, $password, $options);

// Define the SQL with named placeholders
$sql = 'INSERT INTO users (username, email, created_at) VALUES (:username, :email, NOW())';

// Prepare the statement once
$stmt = $pdo->prepare($sql);

// Sample data that could come from a form or API
$users = [
    ['username' => 'alice',   'email' => 'alice@example.com'],
    ['username' => 'bob',     'email' => 'bob@example.com'],
    ['username' => 'charlie', 'email' => 'charlie@example.com'],
];

// Loop over data and execute the prepared statement with bound values
foreach ($users as $user) {
    $stmt->execute([
        ':username' => $user['username'],
        ':email'    => $user['email'],
    ]);
}

// Fetch rows with a SELECT using positional placeholders
$selectSql = 'SELECT id, username, email FROM users WHERE email LIKE ?';
$selectStmt = $pdo->prepare($selectSql);
$selectStmt->execute(['%example.com']); // Bind the wildcard search pattern
$results = $selectStmt->fetchAll();

foreach ($results as $row) {
    echo "ID: {$row['id']}, Username: {$row['username']}, Email: {$row['email']}\n";
}
?>
*/

/* Laravel
Topic: Laravel Queues with Redis

Explanation:  
Laravel queues allow time‑consuming tasks to be processed in the background, improving request response times.  
Redis can be used as a fast, in‑memory driver for storing and retrieving queued jobs.  
By configuring the queue connection to Redis, you can push jobs onto a Redis list and have workers process them asynchronously.  
The queue system handles job retries, failures, and can be scaled horizontally by adding more workers.  
This approach is ideal for sending emails, processing uploads, or any task that does not need to block the main request cycle.

Code Example with Comments:

<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

// This job will be placed onto the Redis queue and processed by a worker
class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $userId; // Identifier for the user we want to email

    // Constructor receives data needed for the job
    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    // The handle method contains the logic that runs when the job is processed
    public function handle()
    {
        // Retrieve the user model
        $user = \App\Models\User::find($this->userId);

        // If the user exists, send the welcome email
        if ($user) {
            \Mail::to($user->email)->send(new \App\Mail\WelcomeMail($user));
        }
    }
}

// ---------------------------------------------------
// Dispatching the job from a controller or service
use App\Jobs\SendWelcomeEmail;

// Assume $user is an instance of the User model
SendWelcomeEmail::dispatch($user->id); // This pushes the job onto the Redis queue

// ---------------------------------------------------
// .env configuration (add these lines)
// QUEUE_CONNECTION=redis
// REDIS_HOST=127.0.0.1
// REDIS_PASSWORD=null
// REDIS_PORT=6379

// ---------------------------------------------------
// config/queue.php (relevant section)
'connections' => [

    // Other connections ...

    'redis' => [
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => env('REDIS_QUEUE', 'default'),
        'retry_after' => 90,
        'block_for' => null,
    ],

],

// ---------------------------------------------------
// Running the worker (execute in terminal)
// php artisan queue:work redis --sleep=3 --tries=3

// This command starts a worker that listens to the Redis queue, sleeps 3 seconds when no jobs are found, and retries a failed job up to 3 times.
*/

/* MySQL
Topic: Recursive Common Table Expressions (CTE) in MySQL

Explanation:  
A Recursive CTE lets you query hierarchical or tree‑structured data in a single SELECT statement.  
It consists of an anchor query that provides the starting rows and a recursive query that references the CTE itself.  
MySQL evaluates the anchor part first, then repeatedly applies the recursive part until no new rows are produced.  
You can control the depth of recursion with the MAX_RECURSION_DEPTH system variable or by adding a level limit in the query.  
Recursive CTEs are useful for organizational charts, bill‑of‑materials, folder structures, or any data that references itself.

Code example (comments start with --):

-- Sample table representing an employee hierarchy
CREATE TABLE employees (
    emp_id INT PRIMARY KEY,
    emp_name VARCHAR(50),
    manager_id INT NULL   -- NULL indicates top‑level manager
);

-- Insert sample data
INSERT INTO employees VALUES
(1, 'Alice', NULL),      -- CEO
(2, 'Bob', 1),           -- reports to Alice
(3, 'Carol', 1),         -- reports to Alice
(4, 'Dave', 2),          -- reports to Bob
(5, 'Eve', 2),           -- reports to Bob
(6, 'Frank', 3);         -- reports to Carol

-- Recursive CTE to list all subordinates of a given manager (e.g., manager_id = 1)
WITH RECURSIVE subordinates AS (
    -- Anchor member: start with the selected manager
    SELECT emp_id, emp_name, manager_id, 1 AS level
    FROM employees
    WHERE manager_id = 1

    UNION ALL

    -- Recursive member: find employees whose manager is in the previous level
    SELECT e.emp_id, e.emp_name, e.manager_id, s.level + 1
    FROM employees e
    INNER JOIN subordinates s ON e.manager_id = s.emp_id
)
SELECT emp_id, emp_name, manager_id, level
FROM subordinates
ORDER BY level, emp_id;
*/

/* JavaScript
Topic: JavaScript Closures

Explanation:  
A closure is a function that retains access to the variables of its outer (enclosing) function even after that outer function has finished executing. This happens because the inner function forms a lexical environment that keeps references to the outer scope’s variables. Closures are useful for data privacy, creating function factories, and maintaining state in asynchronous callbacks. They enable patterns such as the module pattern and memoization without exposing internal details. Understanding closures is essential for writing robust, functional‑style JavaScript code.

Code example with comments:  

function makeCounter(initialValue) {               // outer function creates a private variable
    let count = initialValue;                     // this variable is captured by the inner function

    return function() {                          // the inner function forms a closure over 'count'
        count += 1;                               // it can read and modify the private variable
        return count;                             // each call returns the updated count
    };
}

const counterA = makeCounter(0);                  // create a new counter starting at 0
console.log(counterA()); // 1
console.log(counterA()); // 2

const counterB = makeCounter(10);                 // independent counter with its own 'count' variable
console.log(counterB()); // 11
console.log(counterA()); // 3   // counterA retains its own state, unaffected by counterB.
*/

/* AI
Topic Name: Few‑Shot Prompt Engineering with OpenAI Chat Completion API  

Explanation:  
This technique shows the model a small number of example interactions (the “shots”) before asking the real question, guiding it toward the desired response style. By embedding the examples directly in the user message, you avoid extra system messages and keep context compact. It works well for tasks like formatting, role‑playing, or extracting structured data. Adjust temperature and max_tokens to balance creativity and brevity. The approach is model‑agnostic and can be reused across different OpenAI endpoints.  

Code Example (Python, using openai library):  
import openai  

# Insert your OpenAI API key here  
openai.api_key = "sk-YOUR_API_KEY"  

# Build a few‑shot prompt that demonstrates the desired pattern  
few_shot_prompt = """You are a helpful travel assistant.  
User: I need a 3‑day itinerary for Kyoto focusing on food.  
Assistant: Day 1: Breakfast at Nishiki Market, lunch at a ramen shop, dinner at a kaiseki restaurant.  
User: Suggest a budget‑friendly hotel near Gion.  
Assistant: Stay at Guest House Kyoto Costa, a clean, centrally located option for under $80 per night.  
User: """  

# Call the ChatCompletion endpoint with the constructed prompt  
response = openai.ChatCompletion.create(  
    model="gpt-4o-mini",               # Choose a model that supports chat format  
    messages=[{"role": "user", "content": few_shot_prompt}],  
    temperature=0.7,                  # Moderate randomness for natural answers  
    max_tokens=200                    # Limit length of the generated reply  
)  

# Print the assistant's answer, which follows the pattern shown above  
print(response.choices[0].message.content)
*/

