<?php
// 2026-12-10 15:44:43

/* PHP
Topic: Prepared Statements with PDO

Explanation:
Prepared statements separate SQL code from its data, which prevents SQL injection attacks. PDO (PHP Data Objects) provides a consistent interface for working with many database systems. When a statement is prepared, the database parses and compiles it once, then you can execute it repeatedly with different parameters. Binding values can be done by position or by name, improving readability. Errors are handled via exceptions, making debugging easier and code more robust.

Code example:
<?php
// Enable exceptions for PDO errors
$dsn = 'mysql:host=localhost;dbname=testdb;charset=utf8mb4';
$username = 'dbuser';
$password = 'dbpass';

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}

// SQL with named placeholders
$sql = 'INSERT INTO users (username, email, created_at) VALUES (:username, :email, :created_at)';

// Prepare the statement once
$stmt = $pdo->prepare($sql);

// Data to insert
$data = [
    ':username'   => 'alice',
    ':email'      => 'alice@example.com',
    ':created_at' => date('Y-m-d H:i:s')
];

// Execute with bound values
try {
    $stmt->execute($data);
    echo 'User inserted with ID: ' . $pdo->lastInsertId();
} catch (PDOException $e) {
    echo 'Insert failed: ' . $e->getMessage();
}
?>
*/

/* Laravel
Topic: Laravel Event Broadcasting with Pusher

Explanation:  
Event broadcasting lets you push server‑side events to the client in real time, enabling features like live notifications, chat, and dashboards. Laravel provides a clean API to broadcast events over drivers such as Pusher, Ably, or a self‑hosted WebSocket server. By implementing the ShouldBroadcast interface on an event class, Laravel automatically serialises the data and sends it to the configured broadcaster. The client can listen for these events using Laravel Echo, which abstracts the underlying WebSocket implementation. This approach decouples the event generation from the front‑end handling and scales well with multiple listeners.

Code example (PHP and JavaScript with comments):

// app/Events/MessageSent.php
<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;   // use PresenceChannel for private presence
use Illuminate\Broadcasting\PrivateChannel;    // use PrivateChannel for private events
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;   // data that will be sent to the client

    public function __construct($message)
    {
        $this->message = $message;
    }

    // Define the channel the event should broadcast on
    public function broadcastOn()
    {
        // broadcasting on a private channel named 'chat.{roomId}'
        return new PrivateChannel('chat.1');
    }

    // Optionally customize the event name received on the client
    public function broadcastAs()
    {
        return 'MessageSent';
    }
}

// routes/web.php (triggering the event)
use App\Events\MessageSent;
use Illuminate\Support\Facades\Route;

Route::post('/send-message', function () {
    $content = request('content');
    // Dispatch the event; Laravel will broadcast it automatically
    broadcast(new MessageSent($content));
    return response()->json(['status' => 'Message broadcasted']);
});

// resources/js/bootstrap.js (Laravel Echo setup)
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Initialize Echo with Pusher credentials from .env
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: process.env.MIX_PUSHER_APP_KEY,
    cluster: process.env.MIX_PUSHER_APP_CLUSTER,
    forceTLS: true
});

// resources/js/app.js (listening for the event)
window.Echo.private('chat.1')
    .listen('.MessageSent', (e) => {
        console.log('New message received:', e.message);
        // Update the UI, e.g., prepend the message to a chat window
    });

// .env (relevant Pusher settings)
PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-app-key
PUSHER_APP_SECRET=your-app-secret
PUSHER_APP_CLUSTER=mt1
BROADCAST_DRIVER=pusher

// config/broadcasting.php (ensure the pusher driver is configured)
'pusher' => [
    'driver' => 'pusher',
    'key' => env('PUSHER_APP_KEY'),
    'secret' => env('PUSHER_APP_SECRET'),
    'app_id' => env('PUSHER_APP_ID'),
    'options' => [
        'cluster' => env('PUSHER_APP_CLUSTER'),
        'useTLS' => true,
    ],
],
*/

/* MySQL
Topic: MySQL Stored Procedures with IN, OUT, and INOUT Parameters

Explanation:  
Stored procedures are reusable SQL code blocks that can encapsulate complex logic on the server side.  
They can accept input values (IN), return values (OUT), or both modify and return values (INOUT).  
Using parameters makes procedures flexible, allowing the same routine to work with different data.  
Procedures improve performance by reducing client‑server round trips, because multiple statements run in a single call.  
They also enhance security by limiting direct table access; users can be granted EXECUTE rights without exposing underlying tables.

Code example with comments:
CREATE PROCEDURE GetEmployeeStats (
    IN  p_department_id INT,          -- input: department to analyze
    OUT p_total_salary   DECIMAL(10,2), -- output: total salary of the department
    INOUT p_employee_count INT        -- input/output: initial count, returns final count
)
BEGIN
    -- Calculate total salary for the given department
    SELECT SUM(salary) INTO p_total_salary
    FROM employees
    WHERE department_id = p_department_id;

    -- Count employees in the department, add to the incoming count
    SELECT COUNT(*) INTO p_employee_count
    FROM employees
    WHERE department_id = p_department_id;

    -- If the input count was NULL, set it to the calculated count
    IF p_employee_count IS NULL THEN
        SET p_employee_count = 0;
    END IF;
END;

-- Example of calling the procedure
SET @dept_id = 3;
SET @total_sal = 0;
SET @emp_cnt = 5;   -- starting count, will be overwritten
CALL GetEmployeeStats(@dept_id, @total_sal, @emp_cnt);
SELECT @total_sal AS TotalSalary, @emp_cnt AS EmployeeCount;
*/

/* JavaScript
Topic: Closures in JavaScript

Explanation:  
A closure is a function that retains access to the variables of its outer (enclosing) function even after that outer function has finished executing. This happens because the inner function forms a lexical binding to the variables in its surrounding scope. Closures are useful for data privacy, creating function factories, and preserving state between calls without using global variables. They enable patterns such as memoization, partial application, and the module pattern. Understanding closures helps you write more modular and maintainable code.

Code example with comments:  

function makeCounter() {                     // outer function creates a private variable
    let count = 0;                           // this variable is scoped to makeCounter
    return function() {                     // inner function forms a closure over count
        count += 1;                          // modifies the captured variable
        console.log('Current count:', count);
    };
}

const counterA = makeCounter();   // each call to makeCounter gets its own closure
const counterB = makeCounter();

counterA(); // Current count: 1
counterA(); // Current count: 2
counterB(); // Current count: 1   (separate closure, independent state)
*/

/* AI
Topic Name: Few-Shot Prompt Engineering with OpenAI Chat Completion API  

Explanation:  
Few-shot prompting supplies the model with a small number of example interactions to shape its behavior without fine‑tuning. By presenting a clear pattern—question, answer pairs—the model can infer the desired format and style for new inputs. This technique is especially useful for tasks like text classification, data extraction, or generating code snippets where the required output follows a predictable template. The approach reduces the need for large training datasets and can be adjusted on the fly by swapping examples. It works well with the Chat Completion endpoint, which expects a list of messages with designated roles.

Code Example (Python, using the openai library):  

import os  
import openai  

# Load your API key from an environment variable or directly set it here  
openai.api_key = os.getenv("OPENAI_API_KEY")  

# Define a few-shot prompt as a sequence of messages  
few_shot_messages = [  
    {"role": "system", "content": "You are a helpful assistant that extracts product names and prices from user queries."},  
    {"role": "user", "content": "I need the price of the iPhone 14."},  
    {"role": "assistant", "content": "Product: iPhone 14\nPrice: $799"},  
    {"role": "user", "content": "How much does a Samsung Galaxy S23 cost?"},  
    {"role": "assistant", "content": "Product: Samsung Galaxy S23\nPrice: $749"}  
]  

# New user query that follows the same pattern  
new_query = {"role": "user", "content": "What is the price of a MacBook Pro 16-inch?"}  

# Combine the few-shot examples with the new query  
messages = few_shot_messages + [new_query]  

# Call the Chat Completion API  
response = openai.ChatCompletion.create(  
    model="gpt-4o-mini",          # Choose a model that supports chat format  
    messages=messages,  
    temperature=0.0               # Deterministic output for extraction tasks  
)  

# Print the assistant's answer  
print(response.choices[0].message["content"])  
*/

