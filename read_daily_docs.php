<?php
// 2026-12-04 02:21:38

/* PHP
Topic: PDO (PHP Data Objects) Prepared Statements

Explanation:
Prepared statements in PDO allow you to safely execute SQL queries with user‑supplied data. They separate the query structure from the actual values, preventing SQL injection attacks. When a statement is prepared, the database parses and compiles it once, then you can bind different parameters each time you execute it. This approach also improves performance for repeated queries. PDO supports named and positional placeholders, and it works with many database systems using a consistent API.

Code example (with comments):
<?php
// Create a new PDO instance (replace DSN, username, password with your own)
$dsn = 'mysql:host=localhost;dbname=testdb;charset=utf8mb4';
$username = 'dbuser';
$password = 'dbpass';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Fetch rows as associative arrays
];
$pdo = new PDO($dsn, $username, $password, $options);

// Define an INSERT query with named placeholders
$sql = "INSERT INTO users (username, email, created_at) VALUES (:username, :email, NOW())";

// Prepare the statement once
$stmt = $pdo->prepare($sql);

// Example data that might come from a form
$inputData = [
    ['username' => 'alice', 'email' => 'alice@example.com'],
    ['username' => 'bob',   'email' => 'bob@example.org'],
    ['username' => 'carol', 'email' => 'carol@example.net']
];

// Loop through data and execute the prepared statement each time
foreach ($inputData as $user) {
    // Bind values to the named placeholders and execute
    $stmt->execute([
        ':username' => $user['username'],
        ':email'    => $user['email']
    ]);
}

// Optionally retrieve the ID of the last inserted row
$lastId = $pdo->lastInsertId();
echo "Last inserted user ID: $lastId\n";
?>
*/

/* Laravel
Topic: Custom Validation Rules in Laravel

Explanation:  
Laravel’s validation system lets you create reusable, object‑oriented rules that encapsulate complex logic. By implementing the Illuminate\Contracts\Validation\Rule interface you define two methods: passes, which contains the validation check, and message, which returns the error text. Custom rules can be injected directly into the validator array, keeping your controller or FormRequest clean and readable. They are especially useful for domain‑specific checks such as format constraints, database lookups, or external API verification. Once created, the rule class can be reused across multiple requests without duplication.

Code example:  
<?php  
namespace App\Rules;  

use Illuminate\Contracts\Validation\Rule;  

class Uppercase implements Rule  
{  
    // Determine if the validation rule passes.  
    public function passes($attribute, $value)  
    {  
        // The value must be completely uppercase.  
        return strtoupper($value) === $value;  
    }  

    // Get the validation error message.  
    public function message()  
    {  
        return 'The :attribute must be uppercase.';  
    }  
}  

// In a controller method or Form Request:  
$request->validate([  
    'title' => ['required', new \App\Rules\Uppercase], // Apply the custom rule  
]);  
*/

/* MySQL
Topic: Common Table Expressions (CTEs) in MySQL  

Explanation:  
A Common Table Expression is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement.  
CTEs improve query readability by allowing you to define subqueries with meaningful names before using them.  
They support recursion, enabling hierarchical queries such as organizational charts or tree traversals.  
MySQL introduced support for CTEs in version 8.0, making complex queries easier to write and maintain.  
Multiple CTEs can be defined in a single WITH clause, separated by commas, and are scoped only to the statement that follows.  

Code example (with comments):  
WITH RECURSIVE employee_hierarchy AS (  
    -- Anchor member: select the top‑level manager(s)  
    SELECT employee_id, manager_id, name, 1 AS level  
    FROM employees  
    WHERE manager_id IS NULL  
  
    UNION ALL  
  
    -- Recursive member: find subordinates of the previous level  
    SELECT e.employee_id, e.manager_id, e.name, eh.level + 1  
    FROM employees e  
    INNER JOIN employee_hierarchy eh ON e.manager_id = eh.employee_id  
)  
SELECT employee_id, manager_id, name, level  
FROM employee_hierarchy  
ORDER BY level, manager_id;  
*/

/* JavaScript
Topic: Event Loop and Microtasks  

Explanation:  
The JavaScript runtime uses an event loop to handle asynchronous operations. Tasks like setTimeout callbacks are placed in the macrotask queue, while promises resolve into the microtask queue. After each macrotask completes, the engine processes all pending microtasks before rendering the next frame. Understanding this order helps avoid subtle bugs where code runs later than expected. It also explains why promise callbacks run before timers even if both are scheduled in the same tick.  

Code example:  
function log(message) {  
    console.log(message);  
}  

log('Start');  

setTimeout(() => {  
    // macrotask: runs after the current call stack and all microtasks  
    log('Timeout');  
}, 0);  

Promise.resolve().then(() => {  
    // microtask: runs immediately after the current call stack  
    log('Promise then');  
});  

log('End');  

// Expected output order:  
// Start  
// End  
// Promise then  
// Timeout   (runs after the microtask queue is emptied)
*/

/* AI
Topic: Few‑Shot Prompt Engineering for GPT‑4  

Explanation:  
Few‑shot prompting supplies the model with a small number of example input‑output pairs before the actual query, guiding it to produce responses in the desired format. This technique is especially useful when the task does not have a dedicated fine‑tuned model and you need consistent, structured output. By carefully selecting representative examples, you can control tone, style, and level of detail while keeping token usage low. The examples are placed in the system or user messages so the model treats them as part of the instruction context. Effective few‑shot prompts can dramatically improve accuracy on classification, data extraction, or code generation tasks without additional training.

Code example (Python, OpenAI API) with inline comments:  

import os  
import openai  

# Set your API key – replace with your actual key or use an environment variable  
openai.api_key = os.getenv("OPENAI_API_KEY")  

# Define a few‑shot prompt: two examples of converting natural‑language questions into SQL  
few_shot_prompt = """\
User: Convert the question to SQL: "How many orders were placed in 2023?"  
Assistant: SELECT COUNT(*) FROM orders WHERE YEAR(order_date) = 2023;  

User: Convert the question to SQL: "List the names of customers from New York who spent more than $500."  
Assistant: SELECT name FROM customers WHERE city = 'New York' AND total_spent > 500;  

User: Convert the question to SQL: "______"  
Assistant:"""  

# Replace the blank with the actual user query  
user_query = "How many distinct products were sold in March?"  
full_prompt = few_shot_prompt.replace("______", user_query)  

# Call the ChatCompletion endpoint with the constructed prompt  
response = openai.ChatCompletion.create(  
    model="gpt-4",  
    messages=[  
        {"role": "system", "content": "You are a helpful assistant that translates English questions into SQL queries."},  
        {"role": "user", "content": full_prompt}  
    ],  
    temperature=0.0,   # deterministic output for code generation  
    max_tokens=150  
)  

# Extract and print the generated SQL statement  
sql_output = response.choices[0].message.content.strip()  
print("Generated SQL:", sql_output)  
*/

