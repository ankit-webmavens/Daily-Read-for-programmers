<?php
// 2026-12-26 07:38:38

/* PHP
Topic: PHP Generators (Memory‑efficient iteration)

Explanation:
- Generators allow you to write functions that can be iterated like arrays without building the entire dataset in memory.  
- They use the `yield` keyword to return values one at a time, pausing the function’s execution between each yield.  
- This is especially useful for processing large data streams, reading big files, or handling database result sets.  
- Generators implement the Traversable interface, so they can be used directly in foreach loops.  
- Because the state is preserved between yields, you can maintain local variables and complex logic without extra overhead.  
- Using generators can significantly reduce memory consumption and improve performance for large workloads.  

Example code:
<?php
// A generator that yields each line of a large file without loading it all at once
function readFileLines(string $filePath): Generator
{
    // Open the file for reading
    $handle = fopen($filePath, 'r');
    if ($handle === false) {
        throw new RuntimeException("Cannot open file: $filePath");
    }

    // Loop until end of file, yielding one line at a time
    while (!feof($handle)) {
        $line = fgets($handle);
        if ($line !== false) {
            // Trim the line and yield it to the caller
            yield trim($line);
        }
    }

    // Close the file handle when done
    fclose($handle);
}

// Usage: iterate over the lines with a foreach loop
foreach (readFileLines('bigdata.txt') as $number => $line) {
    // Process each line (e.g., print line number and content)
    echo "Line " . ($number + 1) . ": $line\n";
}
?>
*/

/* Laravel
Laravel Service Container & Dependency Injection  

The service container is Laravel’s powerful tool for managing class dependencies and performing automatic injection. It resolves objects automatically, allowing you to type‑hint classes in constructors or controller methods. By binding abstractions to concrete implementations, you can swap implementations without changing the consuming code. This promotes loose coupling, easier testing, and clearer architecture. Use the container directly with app() or via automatic resolution in routes, controllers, or jobs.

Example – binding an interface to an implementation and injecting it into a controller:

<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\PaymentGateway;
use App\Services\StripePaymentGateway;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind the PaymentGateway contract to the Stripe implementation
        $this->app->bind(PaymentGateway::class, StripePaymentGateway::class);
    }
}
?>

<?php
namespace App\Contracts;

interface PaymentGateway
{
    public function charge(float $amount);
}
?>

<?php
namespace App\Services;

use App\Contracts\PaymentGateway;

class StripePaymentGateway implements PaymentGateway
{
    public function charge(float $amount)
    {
        // Here you would call Stripe’s API to process the payment
        return "Charged $$amount using Stripe.";
    }
}
?>

<?php
namespace App\Http\Controllers;

use App\Contracts\PaymentGateway;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $gateway;

    // Laravel automatically injects the bound implementation
    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function charge(Request $request)
    {
        $amount = $request->input('amount');
        // Use the injected payment gateway to charge the amount
        $result = $this->gateway->charge($amount);
        return response()->json(['message' => $result]);
    }
}
?>
*/

/* MySQL
Topic: Recursive Common Table Expressions (CTE) in MySQL

Explanation:
- A recursive CTE lets you query hierarchical or tree‑structured data in a single SELECT statement.  
- It consists of an anchor member (the base rows) and a recursive member (which references the CTE itself).  
- MySQL 8.0+ supports recursive CTEs using the WITH RECURSIVE clause.  
- Useful for organization charts, category trees, bill‑of‑materials, or any parent‑child relationships.  
- The recursion stops automatically when the recursive member returns an empty result set, preventing infinite loops.  

Code Example:
-- Define a sample employee table with id, name, and manager_id (null for top‑level)
CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    manager_id INT NULL,
    FOREIGN KEY (manager_id) REFERENCES employees(id)
);

-- Insert sample data
INSERT INTO employees (id, name, manager_id) VALUES
(1, 'Alice', NULL),   -- CEO
(2, 'Bob', 1),        -- reports to Alice
(3, 'Carol', 1),      -- reports to Alice
(4, 'David', 2),      -- reports to Bob
(5, 'Eve', 2),        -- reports to Bob
(6, 'Frank', 3);      -- reports to Carol

-- Recursive CTE to list all subordinates of a given manager (e.g., manager_id = 1)
WITH RECURSIVE subordinates AS (
    -- Anchor member: start with the manager whose hierarchy we want
    SELECT id, name, manager_id, 0 AS level
    FROM employees
    WHERE id = 1                     -- change this value for a different root manager
    UNION ALL
    -- Recursive member: find employees whose manager_id matches any id already in the CTE
    SELECT e.id, e.name, e.manager_id, s.level + 1
    FROM employees e
    INNER JOIN subordinates s ON e.manager_id = s.id
)
SELECT id, name, manager_id, level
FROM subordinates
ORDER BY level, manager_id, id; 

-- The result shows the hierarchy with a 'level' column indicating depth from the root manager.
*/

/* JavaScript
Topic: JavaScript Closures

Explanation:
A closure is a function that retains access to the variables of its lexical environment even after that outer function has finished executing. It allows inner functions to remember the scope in which they were created, enabling data encapsulation and private state. Closures are created every time a function is defined, and they capture the surrounding variables at that moment. They are widely used for factory functions, event handlers, and maintaining state across asynchronous calls. Understanding closures helps avoid common pitfalls such as unintended memory retention or variable shadowing.

Code example with comments:
function createCounter(initialValue) {                 // Outer function that defines a private variable
    let count = initialValue;                         // Private variable accessible only inside the closure

    return function increment(step) {                 // Inner function forms a closure over 'count'
        count += step;                                // Modifies the captured 'count' variable
        return count;                                 // Returns the updated count
    };
}

const counter = createCounter(10);                     // 'counter' now holds the inner function with its own closure
console.log(counter(5));   // Outputs 15, count is now 15
console.log(counter(3));   // Outputs 18, count is now 18

// Each call to createCounter creates a separate closure with its own independent 'count' variable
const anotherCounter = createCounter(0);
console.log(anotherCounter(2)); // Outputs 2, independent of the first counter's state.
*/

/* AI
Topic: Few‑Shot Prompt Engineering with the OpenAI Chat Completion API  

Explanation:  
Few‑shot prompting supplies the model with a small number of example interactions that illustrate the desired behavior, letting the model infer the pattern without extensive fine‑tuning. By carefully constructing a prompt that includes a clear instruction, several input‑output pairs, and the new user query, you can achieve reliable, task‑specific responses. This technique works well for classification, data extraction, and code generation tasks where you have only a handful of examples. The approach is model‑agnostic and can be applied to any ChatGPT‑style endpoint. Adjusting the temperature and max_tokens parameters helps control creativity versus determinism in the output.

Code example (Python, using the openai library):

import os
import openai

# Load your API key from an environment variable
openai.api_key = os.getenv("OPENAI_API_KEY")

def few_shot_completion(user_question):
    # Construct a prompt that includes two demonstration Q&A pairs
    system_message = {
        "role": "system",
        "content": "You are an assistant that extracts the programming language from a code snippet."
    }

    examples = [
        {
            "role": "user",
            "content": "def add(a, b):\n    return a + b"
        },
        {
            "role": "assistant",
            "content": "Python"
        },
        {
            "role": "user",
            "content": "function greet() {\n  console.log('Hello');\n}"
        },
        {
            "role": "assistant",
            "content": "JavaScript"
        }
    ]

    # Append the new user query after the examples
    new_query = {"role": "user", "content": user_question}

    # Build the message list for the API call
    messages = [system_message] + examples + [new_query]

    # Call the chat completion endpoint
    response = openai.ChatCompletion.create(
        model="gpt-4o-mini",          # choose a model that supports chat
        messages=messages,
        temperature=0.0,               # deterministic output for classification
        max_tokens=10                  # we only need a short language name
    )

    # Extract and return the assistant's reply
    return response.choices[0].message.content.strip()

# Example usage
if __name__ == "__main__":
    test_snippet = "public static void main(String[] args) {\n    System.out.println(\"Hi\");\n}"
    language = few_shot_completion(test_snippet)
    print(f"Detected language: {language}")   # Expected output: Java
*/

