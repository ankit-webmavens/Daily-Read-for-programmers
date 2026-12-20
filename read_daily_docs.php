<?php
// 2026-12-20 06:53:21

/* PHP
Topic: PDO Prepared Statements

Explanation:  
PDO (PHP Data Objects) provides a uniform interface for accessing different databases. Using prepared statements with PDO helps prevent SQL injection by separating query structure from data. Placeholders are used in the SQL query and values are bound later, allowing the database driver to handle escaping. Prepared statements can also improve performance when the same query is executed multiple times with different parameters. This approach makes the code more secure and easier to maintain across various database systems.

Code example with comments:  

<?php
// Create a new PDO instance (replace DSN, username, and password as needed)
$pdo = new PDO('mysql:host=localhost;dbname=testdb;charset=utf8mb4', 'dbuser', 'dbpass');
// Set error mode to exceptions for better error handling
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Define an SQL statement with named placeholders
$sql = "INSERT INTO users (username, email, created_at) VALUES (:username, :email, :created_at)";

// Prepare the statement
$stmt = $pdo->prepare($sql);

// Bind values to the placeholders
$stmt->bindValue(':username', 'johndoe', PDO::PARAM_STR);
$stmt->bindValue(':email', 'john@example.com', PDO::PARAM_STR);
$stmt->bindValue(':created_at', date('Y-m-d H:i:s'), PDO::PARAM_STR);

// Execute the prepared statement
$stmt->execute();

// Check how many rows were inserted
echo $stmt->rowCount() . " row(s) inserted.\n";
?>
*/

/* Laravel
Topic: Laravel Queues with Redis  

Explanation:  
Laravel queues allow you to defer time‑consuming tasks such as sending emails, processing images, or calling external APIs. By using Redis as the queue driver you get a fast, in‑memory data store that can handle high throughput. Jobs are defined as simple PHP classes that implement the `ShouldQueue` interface and are placed on the queue with the `dispatch()` helper. Workers listen on the queue and process jobs in the background, keeping your HTTP response quick. Laravel provides artisan commands to start and monitor workers, and you can configure retry attempts and back‑off strategies in the job class.

Code example:  

// app/Jobs/SendWelcomeEmail.php  
<?php  
namespace App\Jobs;  

use App\Mail\WelcomeMail;  
use Illuminate\Bus\Queueable;  
use Illuminate\Contracts\Queue\ShouldQueue;  
use Illuminate\Foundation\Bus\Dispatchable;  
use Illuminate\Queue\InteractsWithQueue;  
use Illuminate\Queue\SerializesModels;  
use Illuminate\Support\Facades\Mail;  

class SendWelcomeEmail implements ShouldQueue  
{  
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;  

    protected $user;  

    // The number of times the job may be attempted.  
    public $tries = 3;  

    // Delay in seconds before retrying a failed job.  
    public $backoff = 10;  

    public function __construct($user)  
    {  
        $this->user = $user;  
    }  

    public function handle()  
    {  
        // Send the welcome email to the user.  
        Mail::to($this->user->email)->send(new WelcomeMail($this->user));  
    }  
}  

// Dispatching the job (e.g., from a controller)  
use App\Jobs\SendWelcomeEmail;  

public function register(Request $request)  
{  
    $user = User::create($request->all());  

    // Place the job onto the Redis queue named "default".  
    SendWelcomeEmail::dispatch($user);  

    return response()->json(['message' => 'User registered, email queued']);  
}  

// .env settings for Redis queue  
QUEUE_CONNECTION=redis  

// config/queue.php (relevant section)  
'redis' => [  
    'driver' => 'redis',  
    'connection' => 'default',  
    'queue' => env('REDIS_QUEUE', 'default'),  
    'retry_after' => 90,  
    'block_for' => null,  
],  

// Starting a queue worker  
php artisan queue:work redis --queue=default --timeout=60  

// To monitor jobs, you can use Laravel Horizon (optional) for a dashboard.  
*/

/* MySQL
Topic: Common Table Expressions (CTEs) and Recursive Queries

Explanation:  
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement.  
CTEs improve readability by allowing you to break complex queries into logical building blocks.  
When a CTE is defined with the RECURSIVE keyword, it can reference itself to produce hierarchical or tree‑structured results.  
Recursive CTEs consist of an anchor member (the base case) and a recursive member that repeatedly references the CTE until a termination condition is met.  
MySQL 8.0+ supports both non‑recursive and recursive CTEs, making it easier to work with adjacency‑list models such as employee‑manager hierarchies.  
Use CTEs instead of derived tables when you need to reference the intermediate result multiple times or when you want clearer, maintainable SQL code.

Code example (finding all sub‑ordinates of a manager in an employee hierarchy):

-- Anchor member: start with the manager whose ID is 3  
WITH RECURSIVE employee_hierarchy AS (  
    SELECT employee_id, manager_id, employee_name, 1 AS level  
    FROM employees  
    WHERE manager_id = 3  
  
    UNION ALL  
  
    -- Recursive member: find employees whose manager is already in the hierarchy  
    SELECT e.employee_id, e.manager_id, e.employee_name, eh.level + 1  
    FROM employees e  
    INNER JOIN employee_hierarchy eh ON e.manager_id = eh.employee_id  
)  
SELECT employee_id, manager_id, employee_name, level  
FROM employee_hierarchy  
ORDER BY level, employee_name;  
*/

/* JavaScript
Topic: Closures in JavaScript

Explanation:  
A closure is a function that retains access to the variables of its lexical scope even after that outer function has finished executing.  
Closures enable data encapsulation, allowing private state that cannot be accessed directly from the outside.  
They are created every time a function is defined, capturing the surrounding environment at that moment.  
Common uses include factories, module patterns, and maintaining state in asynchronous callbacks.  
Understanding closures is essential for writing modular, memory‑efficient, and bug‑free code.

Code example with comments:  
function createCounter(initialValue) {  
    // `count` is a private variable that lives in the outer function’s scope  
    let count = initialValue;  

    // The inner function forms a closure, keeping a reference to `count`  
    return function increment(step = 1) {  
        // Modify the private `count` variable each time the inner function is called  
        count += step;  
        // Return the updated value to the caller  
        return count;  
    };  
}  

// Create a new counter starting at 10  
const counter = createCounter(10);  

console.log(counter());      // 11 (default step of 1)  
console.log(counter(5));     // 16 (adds 5)  
console.log(counter(2));     // 18 (adds 2)  

// The `count` variable cannot be accessed directly from the outside, preserving encapsulation.
*/

/* AI
Topic: Few‑Shot Prompt Engineering with OpenAI’s Chat Completion API  

Explanation:  
Few‑shot prompting supplies the model with a handful of example interactions before the actual query, teaching it the desired format, tone, or reasoning pattern. This technique works especially well with chat‑style models because each example is encoded as a separate message, preserving role information. By mixing system messages (guidelines) with user‑assistant pairs, you can steer the model to produce consistent outputs without fine‑tuning. The approach is lightweight, requires only a few lines of code, and can be adapted on the fly for different tasks. It is particularly useful for programmers who need structured responses, such as code snippets, documentation, or error explanations.

Code example (Python, using the OpenAI library):

import openai  

# Set your API key – replace with your actual key or use an environment variable  
openai.api_key = "sk-YOUR_API_KEY"  

# System message defines the overall behavior of the assistant  
system_msg = { "role": "system", "content": "You are a helpful assistant that provides concise Python code examples with clear comments." }  

# Few‑shot examples: a user asks for a function, assistant replies with code  
example1_user = { "role": "user", "content": "Write a function that returns the factorial of a number." }  
example1_assistant = {  
    "role": "assistant",  
    "content": """def factorial(n):\n    # Return 1 for the base case (0! = 1)\n    if n == 0:\n        return 1\n    # Recursive call: n * (n-1)!\n    return n * factorial(n-1)"""  
}  

# Second example showing handling of edge cases  
example2_user = { "role": "user", "content": "Provide a function that checks if a string is a palindrome, ignoring case and spaces." }  
example2_assistant = {  
    "role": "assistant",  
    "content": """def is_palindrome(s):\n    # Remove spaces and convert to lower case\n    cleaned = ''.join(c.lower() for c in s if c.isalnum())\n    # Compare the string with its reverse\n    return cleaned == cleaned[::-1]"""  
}  

# The actual query we want the model to answer  
new_user = { "role": "user", "content": "Give a Python function that merges two sorted lists into a single sorted list." }  

# Assemble the message list in order: system, few‑shot pairs, new query  
messages = [system_msg, example1_user, example1_assistant, example2_user, example2_assistant, new_user]  

# Call the chat completion endpoint  
response = openai.ChatCompletion.create(  
    model="gpt-4o-mini",   # or any chat‑compatible model you have access to  
    messages=messages,  
    temperature=0.2        # low temperature for deterministic code output  
)  

# Extract and print the assistant’s reply  
assistant_reply = response["choices"][0]["message"]["content"]  
print(assistant_reply)
*/

