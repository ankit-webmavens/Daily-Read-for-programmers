<?php
// 2026-12-12 15:55:32

/* PHP
Topic: Using PDO Prepared Statements for Secure Database Queries

Explanation:  
Prepared statements separate SQL code from data, preventing SQL injection attacks by sending the query structure to the database before the values. PDO (PHP Data Objects) provides a consistent interface for many database systems, making it easier to write portable code. You prepare a statement with placeholders, bind the actual values, and then execute the query. This method also improves performance when the same query is run multiple times with different parameters. Proper error handling with exceptions ensures any database issues are caught and managed gracefully.

Code example with comments:
<?php
// Enable PDO exceptions for error handling
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// Create a new PDO instance (replace placeholders with real credentials)
$pdo = new PDO('mysql:host=localhost;dbname=example_db;charset=utf8mb4', 'db_user', 'db_pass', $options);

// SQL query with named placeholders
$sql = "INSERT INTO users (username, email, created_at) VALUES (:username, :email, NOW())";

try {
    // Prepare the statement once
    $stmt = $pdo->prepare($sql);

    // Sample data to insert
    $users = [
        ['username' => 'alice', 'email' => 'alice@example.com'],
        ['username' => 'bob',   'email' => 'bob@example.com'],
    ];

    // Execute the prepared statement for each user
    foreach ($users as $user) {
        // Bind values to the named placeholders and execute
        $stmt->execute([
            ':username' => $user['username'],
            ':email'    => $user['email'],
        ]);
    }

    echo "Users inserted successfully.";
} catch (PDOException $e) {
    // Handle any errors that occur during the process
    echo "Database error: " . $e->getMessage();
}
?>
*/

/* Laravel
Topic: Laravel Queues with Redis

Explanation:  
Laravel queues allow you to defer time‑consuming tasks such as sending emails, processing images, or calling external APIs. By configuring the queue driver to use Redis, you get a fast, in‑memory data store that can handle high‑throughput job dispatching. Each queued job is serialized and pushed onto a Redis list, then workers pull jobs from the list and execute them in the background. This decouples heavy work from the request cycle, improving response times and user experience. Laravel provides artisan commands to start and supervise workers, and you can monitor queue health through the built‑in dashboard or third‑party tools.

Code example (a simple job and dispatch using Redis):

<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

// The job class must implement ShouldQueue to be processed asynchronously
class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userEmail;

    // Constructor receives data that will be serialized for the job
    public function __construct(string $userEmail)
    {
        $this->userEmail = $userEmail;
    }

    // The handle method contains the logic that runs when the job is processed
    public function handle()
    {
        // Here you would typically call a Mailable or a service class
        \Mail::to($this->userEmail)->send(new \App\Mail\WelcomeMail());
        // Log for demonstration purposes
        \Log::info("Welcome email sent to {$this->userEmail}");
    }
}

// Dispatching the job from a controller or any other part of the app
use App\Jobs\SendWelcomeEmail;

$userEmail = 'newuser@example.com';

// The dispatch helper pushes the job onto the Redis queue defined in config/queue.php
SendWelcomeEmail::dispatch($userEmail);

// To start a worker that listens to the default queue using the Redis driver,
// run the following Artisan command in the terminal:
// php artisan queue:work redis --queue=default --sleep=3 --tries=3

// The worker will continuously poll Redis, pull jobs, and execute the handle method.  
*/

/* MySQL
Topic: Stored Procedures with IN, OUT, and INOUT Parameters

Explanation:  
A stored procedure is a precompiled set of SQL statements that can be executed repeatedly on the MySQL server.  
It can accept input parameters (IN), return values through output parameters (OUT), or both using INOUT.  
Using parameters makes procedures flexible, allowing callers to provide data and retrieve results without extra queries.  
Parameters are defined with their data types in the procedure header and are accessed like regular variables inside the body.  
When calling a procedure, you must provide arguments for IN and INOUT parameters, and you can capture OUT values into user-defined variables.

Code example with comments:  

DELIMITER $$  
CREATE PROCEDURE calculate_discount(  
    IN p_price DECIMAL(10,2),        -- input: original price  
    IN p_rate DECIMAL(5,2),          -- input: discount rate (e.g., 0.15 for 15%)  
    OUT p_discounted_price DECIMAL(10,2)   -- output: price after discount  
)  
BEGIN  
    DECLARE v_discount_amount DECIMAL(10,2);  
    SET v_discount_amount = p_price * p_rate;                -- compute discount amount  
    SET p_discounted_price = p_price - v_discount_amount;    -- set output parameter  
END $$  
DELIMITER ;  

-- Declare a variable to hold the OUT result  
SET @final_price = 0;  

-- Call the procedure, passing price and rate, and capturing the output  
CALL calculate_discount(100.00, 0.20, @final_price);  

-- Retrieve and display the discounted price  
SELECT @final_price AS discounted_price;
*/

/* JavaScript
Topic: Closures in JavaScript

Explanation:  
A closure is a function that retains access to its lexical scope even when that function is executed outside of its original context.  
It allows inner functions to remember the variables of the outer function after the outer function has finished running.  
Closures are useful for data privacy, creating function factories, and maintaining state across multiple calls.  
Understanding closures helps avoid common pitfalls with asynchronous code and loops.  
They are a fundamental concept that underpins many advanced patterns in JavaScript.

Code example with comments:  
function createCounter(initialValue) {  
    let count = initialValue;                 // count is private to the closure  
      
    return function() {                      // the inner function forms a closure  
        count += 1;                           // it can read and modify count  
        return count;                         // each call returns the updated value  
    };                                        // end of inner function  
}                                            // end of createCounter  

const counter = createCounter(5); // counter is a function that closes over count = 5  
console.log(counter()); // 6  
console.log(counter()); // 7  
console.log(counter()); // 8  

// Even though createCounter has finished executing, the inner function still has access to 'count' through the closure.
*/

/* AI
Topic: Prompt Chaining for Structured Output with OpenAI’s Chat Completion API  

Explanation:  
Prompt chaining breaks a complex task into a series of smaller, well‑defined prompts, letting each step build on the previous result. This approach improves consistency when you need structured data such as JSON, tables, or multi‑step reasoning. By first asking the model to extract raw facts, then to format those facts, you reduce hallucination and simplify downstream parsing. The chain can be orchestrated in code, handling errors or re‑prompting automatically. It is especially useful for developers who want reliable AI‑generated data without manual post‑processing.  

Code example (Python, using the official openai library):  

import os  
import json  
import openai  

# Load your API key from an environment variable  
openai.api_key = os.getenv("OPENAI_API_KEY")  

def get_facts(topic: str) -> str:  
    """First prompt: ask the model to list key facts about a topic."""  
    response = openai.ChatCompletion.create(  
        model="gpt-4o-mini",  
        messages=[  
            {"role": "system", "content": "You are a concise factual extractor."},  
            {"role": "user", "content": f"List five factual bullet points about {topic}."}  
        ],  
        temperature=0.2,  
    )  
    return response.choices[0].message.content.strip()  

def format_as_json(facts: str) -> dict:  
    """Second prompt: ask the model to convert the bullet list into JSON."""  
    response = openai.ChatCompletion.create(  
        model="gpt-4o-mini",  
        messages=[  
            {"role": "system", "content": "You format plain text into a JSON array of strings."},  
            {"role": "user", "content": f"Convert these bullet points to JSON:\n{facts}"}  
        ],  
        temperature=0,  
    )  
    # The model returns a JSON string; parse it safely.  
    json_str = response.choices[0].message.content.strip()  
    return json.loads(json_str)  

# Example usage  
topic_name = "quantum computing"  
raw_facts = get_facts(topic_name)          # Step 1 – extract facts  
structured_data = format_as_json(raw_facts)  # Step 2 – format as JSON  

print("Raw facts:", raw_facts)  
print("Structured JSON:", json.dumps(structured_data, indent=2))  
*/

