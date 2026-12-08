<?php
// 2026-12-08 12:10:37

/* PHP
Topic: PDO Prepared Statements for Secure Database Access

Explanation:
PDO (PHP Data Objects) provides a consistent interface for accessing many different databases. Using prepared statements separates SQL code from data, which prevents SQL injection attacks. Placeholders are used in the query, and actual values are bound later before execution. PDO also supports error handling via exceptions, making debugging easier. This approach improves both security and performance when the same statement is executed multiple times with different parameters.

Code example with comments:
<?php
// Enable exceptions for PDO errors
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// Create a new PDO connection (adjust DSN, username, password as needed)
$pdo = new PDO('mysql:host=localhost;dbname=example_db;charset=utf8mb4', 'db_user', 'db_pass', $options);

// Prepare an INSERT statement with named placeholders
$sql = "INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :password_hash)";
$stmt = $pdo->prepare($sql);

// Sample data to insert
$data = [
    ':username'      => 'johndoe',
    ':email'         => 'johndoe@example.com',
    ':password_hash' => password_hash('secret123', PASSWORD_DEFAULT),
];

// Execute the prepared statement with the data array
$stmt->execute($data);

// Get the ID of the newly inserted row
$newUserId = $pdo->lastInsertId();

echo "New user inserted with ID: " . $newUserId . PHP_EOL;
?>
*/

/* Laravel
Topic: Laravel Event Broadcasting with Pusher

Explanation:  
Laravel’s broadcasting system lets you push server‑side events to the client in real time.  
You define an event class, mark it as broadcastable, and Laravel will serialize the payload.  
In the broadcast configuration you set the driver to “pusher” and supply your Pusher credentials.  
When the event is dispatched, Laravel sends it to Pusher, which then delivers it to any subscribed listeners via WebSockets.  
On the front end, Laravel Echo (or any Pusher client) listens on the specified channel and reacts to the incoming data.

Code example (app/Events/NewMessage.php):
<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;          // Payload that will be sent to the client

    public function __construct(string $message)
    {
        $this->message = $message;   // Store the message when the event is created
    }

    // Define the channel the event should broadcast on
    public function broadcastOn()
    {
        // Use a private channel named "chat.{roomId}"
        return new PrivateChannel('chat.1');
    }

    // Optional: customize the event name that appears on the client
    public function broadcastAs()
    {
        return 'MessageSent';
    }
}
?>

Dispatching the event (e.g., in a controller method):
<?php
use App\Events\NewMessage;

public function sendMessage(Request $request)
{
    $text = $request->input('text');

    // Dispatch the broadcastable event
    event(new NewMessage($text));

    return response()->json(['status' => 'Message broadcasted']);
}
?>

Broadcast configuration (config/broadcasting.php):
'connections' => [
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
    // other connections...
],

Client‑side listening with Laravel Echo (resources/js/app.js):
import Echo from 'laravel-echo';
window.Pusher = require('pusher-js');

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: process.env.MIX_PUSHER_APP_KEY,
    cluster: process.env.MIX_PUSHER_APP_CLUSTER,
    forceTLS: true
});

window.Echo.private('chat.1')
    .listen('.MessageSent', (e) => {
        console.log('New message received:', e.message);
    });
?>
*/

/* MySQL
Topic: Common Table Expressions (CTEs) in MySQL  

Explanation:  
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement.  
CTEs improve readability by allowing you to break complex queries into logical building blocks.  
They support recursion, making it possible to work with hierarchical data such as organization charts or bill‑of‑materials.  
MySQL introduced support for CTEs starting with version 8.0, using the WITH clause.  
CTEs are scoped to the statement that defines them and disappear after the statement finishes.  

Code example with comments:  
-- Define a CTE named "dept_sales" that aggregates total sales per department  
WITH dept_sales AS (  
    SELECT d.department_id, d.name AS department_name, SUM(s.amount) AS total_sales  
    FROM departments d  
    JOIN sales s ON d.department_id = s.department_id  
    GROUP BY d.department_id, d.name  
)  
-- Use the CTE to list departments whose sales exceed $100,000, ordering by highest sales first  
SELECT department_id, department_name, total_sales  
FROM dept_sales  
WHERE total_sales > 100000  
ORDER BY total_sales DESC;  
*/

/* JavaScript
Topic: JavaScript Closures  

Explanation:  
A closure is a function that retains access to its lexical scope even when that function is executed outside of its original context.  
It allows inner functions to reference variables declared in an outer function after the outer function has finished running.  
Closures are created every time a function is defined, enabling data encapsulation and private state.  
They are heavily used for module patterns, callbacks, and functional programming techniques.  
Understanding closures helps avoid common bugs related to variable scope and asynchronous code.  

Code Example:  
function createCounter() {                // outer function creates a private variable  
    let count = 0;                        // this variable is captured by the inner function  

    return function increment() {        // inner function forms a closure over `count`  
        count++;                         // modifies the private variable  
        console.log('Current count:', count);  
    };  
}  

const counterA = createCounter(); // each call gets its own independent `count`  
const counterB = createCounter();  

counterA(); // Current count: 1  
counterA(); // Current count: 2  
counterB(); // Current count: 1   (separate closure)  
*/

/* AI
Topic: Few‑Shot Prompt Engineering for Large Language Models  

Explanation:  
Few‑shot prompting supplies a language model with a small number of example input‑output pairs inside the prompt, guiding it to produce the desired format or style without fine‑tuning.  
It works well when the task is too specific for zero‑shot prompting but you lack enough data for full training.  
By carefully selecting diverse examples, you can steer the model toward consistent, high‑quality responses.  
The technique is model‑agnostic and can be applied to any API that accepts a text prompt.  
When using an API like OpenAI’s, you embed the examples directly in the "messages" or "prompt" field and let the model generate the next completion.

Code Example:
import os
import json
import openai

# Load your API key from an environment variable
openai.api_key = os.getenv("OPENAI_API_KEY")

# Define a few‑shot prompt: a brief instruction followed by example Q&A pairs
few_shot_prompt = """You are an assistant that converts natural‑language math questions into Python code.

Q: What is the sum of the first 10 integers?
A:
def sum_first_n(n):
    return sum(range(1, n+1))
print(sum_first_n(10))

Q: How many prime numbers are less than 50?
A:
def is_prime(x):
    if x < 2:
        return False
    for i in range(2, int(x**0.5) + 1):
        if x % i == 0:
            return False
    return True
print(len([i for i in range(2, 50) if is_prime(i)]))

Q: {question}
A:"""

def generate_code(question: str) -> str:
    """
    Sends the few‑shot prompt with the user's question to the LLM
    and returns the generated Python code as a string.
    """
    prompt = few_shot_prompt.format(question=question)

    response = openai.Completion.create(
        model="text-davinci-003",          # or any other compatible model
        prompt=prompt,
        max_tokens=250,
        temperature=0.0,                  # deterministic output for code
        stop=["Q:", "A:"],                 # stop after the code block
    )
    # The model returns the completion after "A:"; strip leading whitespace
    return response.choices[0].text.lstrip()

# Example usage
user_question = "Calculate the factorial of 7 using recursion."
generated_code = generate_code(user_question)
print("Generated code:\n", generated_code)
*/

