<?php
// 2026-12-21 07:39:51

/* PHP
Topic: Prepared Statements with PDO (PHP Data Objects)

Explanation:
Prepared statements separate the SQL query structure from the data values, which prevents SQL injection attacks.  
PDO provides a uniform interface for many databases, allowing you to switch drivers with minimal code changes.  
You prepare the statement once, bind parameters, and execute it multiple times with different values.  
Binding can be done by position (using ?) or by name (using :name), improving readability.  
Errors are handled via exceptions, making debugging easier and keeping error handling consistent.

Code example:
<?php
// Enable exceptions for PDO errors
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// Create a PDO connection (adjust DSN, username, password as needed)
$pdo = new PDO('mysql:host=localhost;dbname=testdb;charset=utf8mb4', 'dbuser', 'dbpass', $options);

// Define an INSERT query with named placeholders
$sql = "INSERT INTO users (username, email, created_at) VALUES (:username, :email, :created_at)";

// Prepare the statement once
$stmt = $pdo->prepare($sql);

// Sample data array (could come from a form, API, etc.)
$users = [
    ['username' => 'alice', 'email' => 'alice@example.com'],
    ['username' => 'bob',   'email' => 'bob@example.com'],
    ['username' => 'carol', 'email' => 'carol@example.com'],
];

// Loop through data and execute the prepared statement for each row
foreach ($users as $user) {
    // Bind values and execute; created_at gets the current timestamp
    $stmt->execute([
        ':username'   => $user['username'],
        ':email'      => $user['email'],
        ':created_at' => date('Y-m-d H:i:s')
    ]);
}

// Optional: fetch the ID of the last inserted row
$lastId = $pdo->lastInsertId();
echo "Last inserted ID: $lastId\n";
?>
*/

/* Laravel
Topic: Laravel Service Container and Dependency Injection

Explanation:  
The Laravel service container is a powerful tool for managing class dependencies and performing dependency injection automatically. It resolves objects by reading type hints in constructors or method signatures, allowing you to decouple implementation from usage. By binding interfaces to concrete classes in a service provider, you can swap implementations without changing the consuming code. This approach promotes testability, as mock implementations can be injected during unit tests. The container also supports contextual binding, enabling different implementations for the same interface in different parts of the application.

Code Example (with comments):

File: app/Contracts/PaymentGateway.php
<?php
namespace App\Contracts;

interface PaymentGateway
{
    // Charge the given amount and return a boolean status
    public function charge(float $amount): bool;
}
?>

File: app/Services/StripeGateway.php
<?php
namespace App\Services;

use App\Contracts\PaymentGateway;

class StripeGateway implements PaymentGateway
{
    // Simulated charge method for Stripe
    public function charge(float $amount): bool
    {
        // Here you would interact with Stripe's SDK/API
        // For demonstration, we assume the charge always succeeds
        return true;
    }
}
?>

File: app/Providers/AppServiceProvider.php
<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\PaymentGateway;
use App\Services\StripeGateway;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind the PaymentGateway interface to the StripeGateway implementation
        $this->app->bind(PaymentGateway::class, StripeGateway::class);
    }

    public function boot()
    {
        //
    }
}
?>

File: app/Http/Controllers/OrderController.php
<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Contracts\PaymentGateway;

class OrderController extends Controller
{
    protected $paymentGateway;

    // Laravel injects the concrete implementation automatically
    public function __construct(PaymentGateway $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    public function store(Request $request)
    {
        $amount = $request->input('total');

        // Use the injected payment gateway to process the charge
        if ($this->paymentGateway->charge($amount)) {
            return response()->json(['status' => 'Payment successful']);
        }

        return response()->json(['status' => 'Payment failed'], 422);
    }
}
?>
*/

/* MySQL
Topic: Common Table Expressions (CTEs) and Recursive Queries

Explanation: 
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement. 
CTEs improve readability by allowing you to break complex queries into logical building blocks. 
They are defined using the WITH clause and can be either non‑recursive (single-use) or recursive (self‑referencing). 
Recursive CTEs are useful for traversing hierarchical data such as organization charts, category trees, or graph structures. 
The recursion terminates when the anchor query produces no additional rows, preventing infinite loops.

Code example (recursive CTE to list an employee hierarchy):

WITH RECURSIVE EmployeeHierarchy AS
(
    -- Anchor member: start with the top‑level manager (no manager_id)
    SELECT 
        employee_id,
        employee_name,
        manager_id,
        1 AS level
    FROM employees
    WHERE manager_id IS NULL

    UNION ALL

    -- Recursive member: find direct reports of the previous level
    SELECT 
        e.employee_id,
        e.employee_name,
        e.manager_id,
        eh.level + 1 AS level
    FROM employees e
    INNER JOIN EmployeeHierarchy eh
        ON e.manager_id = eh.employee_id
)
SELECT 
    employee_id,
    employee_name,
    manager_id,
    level
FROM EmployeeHierarchy
ORDER BY level, manager_id, employee_id;
*/

/* JavaScript
Topic: JavaScript Closures

Explanation:  
A closure is created when an inner function retains access to the variables of its outer (enclosing) function even after that outer function has finished executing. This allows the inner function to “remember” the environment in which it was created, enabling data privacy and function factories. Closures are fundamental for implementing private state, partial application, and callbacks that need context. Because the captured variables are stored on the heap, they persist as long as any reference to the inner function exists. Understanding closures helps avoid common pitfalls such as unintentionally sharing mutable state across loop iterations.

Code Example:
// Outer function that creates a private counter
function makeCounter(initialValue) {
    // This variable is captured by the inner function
    let count = initialValue;

    // The returned function forms a closure over 'count'
    return function step(increment) {
        // 'count' is still accessible here
        count += increment;
        return count;
    };
}

// Create two independent counters
const counterA = makeCounter(0);
const counterB = makeCounter(10);

console.log(counterA(1)); // 1  (0 + 1)
console.log(counterA(5)); // 6  (1 + 5)
console.log(counterB(2)); // 12 (10 + 2)
console.log(counterB(-3)); // 9  (12 - 3)
*/

/* AI
Topic: Few‑Shot Prompt Engineering with OpenAI’s Chat Completion API  

Explanation:  
Few‑shot prompting supplies the model with a small number of example input‑output pairs within the same request, guiding it toward the desired behavior without fine‑tuning. By placing these examples in the system or user messages, the model can infer the pattern and apply it to new queries. This technique works well for tasks like text classification, data extraction, or style transfer where a full dataset is unavailable. The key is to keep examples concise and representative, and to separate them clearly from the actual user prompt. Proper formatting (e.g., JSON or bullet points) helps the model recognize the structure to replicate.

Code example (Python, using openai library) with inline comments:  

import os                                            # import OS for environment variables
import openai                                         # OpenAI Python SDK

# Load API key from environment variable (set OPENAI_API_KEY beforehand)
openai.api_key = os.getenv("OPENAI_API_KEY")

# Define a few‑shot prompt that teaches the model to convert informal sentences to formal language
few_shot_examples = [
    {"role": "user", "content": "Hey, what's up?"},
    {"role": "assistant", "content": "Hello, how may I assist you?"},
    {"role": "user", "content": "Can you send me that file?"},
    {"role": "assistant", "content": "Could you please forward the file to me?"},
]

# The new query we want the model to transform
new_query = {"role": "user", "content": "Give me the report ASAP"}

# Combine examples with the new query
messages = few_shot_examples + [new_query]

# Call the Chat Completion endpoint
response = openai.ChatCompletion.create(
    model="gpt-4o-mini",          # choose a suitable model
    messages=messages,
    temperature=0.2               # low temperature for deterministic output
)

# Extract and print the transformed sentence
formal_output = response.choices[0].message.content.strip()
print("Formal version:", formal_output)
*/

