<?php
// 2026-12-01 17:53:06

/* PHP
Topic: PDO (PHP Data Objects) for Secure Database Interaction  

Explanation:  
PDO is a PHP extension that provides a consistent interface for accessing different databases.  
It supports prepared statements, which help prevent SQL injection by separating query structure from data.  
With PDO you can switch database drivers (MySQL, PostgreSQL, SQLite, etc.) by changing only the DSN string.  
Error handling is flexible; you can configure PDO to throw exceptions for easier debugging.  
PDO also offers transaction support, allowing you to commit or roll back multiple queries as a single unit.  

Code example (MySQL connection, prepared SELECT, and fetching results):  

<?php
// Data Source Name: specify driver, host, database name, charset
$dsn = 'mysql:host=localhost;dbname=testdb;charset=utf8mb4';

// Database credentials
$username = 'dbuser';
$password = 'dbpass';

try {
    // Create a new PDO instance with error mode set to exceptions
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Prepare a SQL statement with a placeholder
    $stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE status = :status');

    // Bind a value to the placeholder (prevents SQL injection)
    $status = 'active';
    $stmt->bindParam(':status', $status, PDO::PARAM_STR);

    // Execute the prepared statement
    $stmt->execute();

    // Fetch all matching rows as an associative array
    $users = $stmt->fetchAll();

    // Iterate over results
    foreach ($users as $user) {
        echo "ID: {$user['id']}, Name: {$user['name']}, Email: {$user['email']}\n";
    }
} catch (PDOException $e) {
    // Handle connection or query errors
    echo 'Database error: ' . $e->getMessage();
}
?>
*/

/* Laravel
Topic: Custom Validation Rules in Laravel

Explanation:
Custom validation rules let you encapsulate complex validation logic in a reusable class.  
They are generated with the artisan command and must implement the Rule contract.  
Inside the rule you define the passes method for the validation check and the message method for the error text.  
You can inject dependencies (e.g., services or repositories) into the rule’s constructor.  
After creating the rule, apply it in Form Requests or directly in validator arrays just like any built‑in rule.

Code example with comments:

php artisan make:rule ValidPhoneNumber   // creates app/Rules/ValidPhoneNumber.php

<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidPhoneNumber implements Rule
{
    // You may inject services here if needed
    public function __construct()
    {
        // initialization code
    }

    // Determines if the validation rule passes
    public function passes($attribute, $value)
    {
        // Simple example: must be 10 digits and start with a non‑zero digit
        return preg_match('/^[1-9][0-9]{9}$/', $value);
    }

    // Returns the validation error message
    public function message()
    {
        return 'The :attribute must be a valid 10‑digit phone number.';
    }
}

--- Using the custom rule in a Form Request ---

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\ValidPhoneNumber;

class StoreContactRequest extends FormRequest
{
    public function authorize()
    {
        return true;   // adjust authorization as needed
    }

    public function rules()
    {
        return [
            'name'   => 'required|string|max:255',
            'email'  => 'required|email',
            'phone'  => ['required', new ValidPhoneNumber()], // apply custom rule
        ];
    }
}

--- Direct usage in a controller ---

<?php

use Illuminate\Support\Facades\Validator;
use App\Rules\ValidPhoneNumber;

public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'phone' => ['required', new ValidPhoneNumber()],
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator);
    }

    // Continue processing the valid data
}
*/

/* MySQL
Topic: MySQL Indexes – Improving Query Performance  

Explanation:  
Indexes are data structures that allow MySQL to find rows quickly without scanning the entire table.  
A primary key automatically creates a unique clustered index, while secondary indexes are created on other columns.  
Choosing the right columns for indexes can dramatically reduce I/O and execution time for SELECT queries.  
However, indexes consume additional disk space and can slow down INSERT, UPDATE, and DELETE operations because the index must be maintained.  
Use EXPLAIN to verify that a query is using an index and consider covering indexes to avoid extra lookups.

Code example with comments:  

CREATE TABLE employees (  
    emp_id INT AUTO_INCREMENT PRIMARY KEY,   -- primary key creates a clustered index  
    first_name VARCHAR(50),  
    last_name VARCHAR(50),  
    department_id INT,  
    salary DECIMAL(10,2)  
);  

-- Create a secondary index on department_id to speed up department searches  
CREATE INDEX idx_dept ON employees (department_id);  

-- Create a composite index on last_name and first_name for faster name lookups  
CREATE INDEX idx_name ON employees (last_name, first_name);  

-- Use EXPLAIN to see if the query uses the idx_dept index  
EXPLAIN SELECT * FROM employees WHERE department_id = 5;  

-- Drop an index when it is no longer needed  
DROP INDEX idx_name ON employees;   -- removes the composite index  
*/

/* JavaScript
Topic: Closures in JavaScript

Explanation:
A closure is a function that retains access to the variables of its outer (enclosing) function even after that outer function has finished executing.  
Closures enable data privacy by allowing inner functions to manipulate hidden state without exposing it globally.  
They are created every time a function is defined, capturing the lexical environment at that point in time.  
Common use cases include function factories, event handlers, and maintaining state in asynchronous callbacks.  
Understanding closures is essential for mastering functional patterns and avoiding common memory‑leak pitfalls.

Code example with comments:
function makeCounter(initialValue) {          // outer function that creates a private counter
    let count = initialValue;                // this variable is captured by the closure
    return function() {                     // the inner function forms a closure over 'count'
        count += 1;                          // modify the private variable
        return count;                        // expose the updated value
    };
}

const counterA = makeCounter(0); // each call gets its own closure with separate state
console.log(counterA()); // 1
console.log(counterA()); // 2

const counterB = makeCounter(10);
console.log(counterB()); // 11
console.log(counterA()); // 3   // counterA's state is independent from counterB  
*/

/* AI
Topic: Chain‑of‑Thought Prompt Engineering for Complex Reasoning  

Explanation:  
Chain‑of‑Thought (CoT) prompting guides large language models to generate intermediate reasoning steps before delivering a final answer, improving accuracy on multi‑step problems. By explicitly requesting the model to “think step by step,” you encourage it to break down the task into logical sub‑tasks. This technique works well for math, logic puzzles, and code explanations where hidden dependencies exist. CoT prompts can be combined with few‑shot examples to further reinforce the desired reasoning pattern. When integrated into an API call, the same prompt template can be reused across many queries, providing a simple yet powerful tool for developers.

Code example (Python, using OpenAI’s chat completion API):

import os
import json
import openai

# Load your OpenAI API key from an environment variable
openai.api_key = os.getenv("OPENAI_API_KEY")

def chain_of_thought(question: str) -> str:
    """
    Sends a prompt that asks the model to think step‑by‑step before answering.
    Returns the model's full response, including the reasoning trace.
    """
    # Prompt template with an explicit instruction and a few‑shot example
    prompt = (
        "You are a helpful assistant that solves problems by reasoning step by step.\n"
        "Example:\n"
        "Q: A train travels 60 km/h for 2 hours and then 80 km/h for 3 hours. What is the total distance?\n"
        "A: First, compute the distance for each segment.\n"
        "   - 60 km/h * 2 h = 120 km\n"
        "   - 80 km/h * 3 h = 240 km\n"
        "   Then add them together: 120 km + 240 km = 360 km.\n"
        "   The total distance is 360 km.\n"
        "Now solve the following:\n"
        f"Q: {question}\n"
        "A:"
    )

    # Call the chat completion endpoint with a system message that sets the role
    response = openai.ChatCompletion.create(
        model="gpt-4o-mini",
        messages=[
            {"role": "system", "content": "You are a reasoning assistant."},
            {"role": "user", "content": prompt}
        ],
        temperature=0.2,      # low temperature for more deterministic reasoning
        max_tokens=300
    )

    # Extract and return the assistant's answer
    answer = response["choices"][0]["message"]["content"]
    return answer.strip()

# Example usage
if __name__ == "__main__":
    query = "A farmer has 15 chickens. Each chicken lays 2 eggs per day. How many eggs are collected in a week?"
    result = chain_of_thought(query)
    print("Model response with reasoning:\n", result)
*/

