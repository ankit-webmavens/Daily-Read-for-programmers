<?php
// 2026-11-29 09:07:41

/* PHP
Topic: PHP Generators (Yield)

Explanation:
Generators allow you to create iterators without building an entire array in memory.  
They use the `yield` keyword to return a value and pause the function’s execution, resuming on the next iteration.  
This is especially useful for processing large data sets, streaming files, or handling database result sets efficiently.  
Generators reduce memory consumption and can improve performance in I/O‑bound tasks.  
They behave like objects implementing the Traversable interface, so they work with `foreach` loops and other iterator-aware code.

Code example (with comments):

<?php
// Function that generates a sequence of numbers using yield
function numberSequence(int $start, int $end): Generator
{
    // Loop from start to end inclusive
    for ($i = $start; $i <= $end; $i++) {
        // Yield the current number and pause execution
        yield $i;
    }
}

// Using the generator in a foreach loop
foreach (numberSequence(1, 5) as $num) {
    // Each $num is produced on demand, no large array is created
    echo "Number: $num\n";
}

// Example: reading a large file line by line with a generator
function fileLines(string $filePath): Generator
{
    $handle = fopen($filePath, 'r');
    if ($handle) {
        // Yield each line until end of file
        while (($line = fgets($handle)) !== false) {
            yield $line;
        }
        fclose($handle);
    } else {
        throw new RuntimeException("Cannot open file: $filePath");
    }
}

// Process a big file without loading it all into memory
foreach (fileLines('large_log.txt') as $line) {
    // Handle each line individually
    // e.g., parse log entry, filter, etc.
    echo $line;
}
?>
*/

/* Laravel
Topic: Laravel Service Container and Automatic Dependency Injection  

Explanation:  
The Service Container is Laravel’s powerful IoC (Inversion of Control) tool that resolves class dependencies automatically.  
When you type‑hint a class in a controller or any class resolved by the container, Laravel will instantiate it and inject its dependencies.  
You can bind concrete implementations to interfaces, allowing you to swap implementations without changing the consuming code.  
Bindings can be singletons (shared instance) or transient (new instance each time).  
The container also supports contextual binding, which lets you define different implementations for the same interface in different places.  

Code example (illustrating binding an interface and automatic injection in a controller):  

<?php
namespace App\Interfaces;

interface PaymentGateway
{
    public function charge(float $amount);
}

namespace App\Services;

use App\Interfaces\PaymentGateway;

class StripeGateway implements PaymentGateway
{
    // Charge method implementation for Stripe
    public function charge(float $amount)
    {
        // Logic to charge via Stripe API
        return "Charged $$amount using Stripe.";
    }
}

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\PaymentGateway;
use App\Services\StripeGateway;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind the PaymentGateway interface to the StripeGateway concrete class
        $this->app->bind(PaymentGateway::class, StripeGateway::class);
        // For a singleton (shared instance), use $this->app->singleton(...)
    }
}

namespace App\Http\Controllers;

use App\Interfaces\PaymentGateway;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected $paymentGateway;

    // Laravel automatically injects the concrete implementation (StripeGateway)
    public function __construct(PaymentGateway $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    public function process(Request $request)
    {
        $amount = $request->input('amount');
        // Use the injected payment gateway to charge the amount
        $result = $this->paymentGateway->charge($amount);
        return response()->json(['message' => $result]);
    }
}  
*/

/* MySQL
Topic: Common Table Expressions (CTEs) in MySQL 8.0

Explanation:  
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement. CTEs improve query readability by allowing you to break complex logic into named subqueries. They can be recursive, enabling hierarchical data processing such as traversing parent‑child relationships. MySQL supports both non‑recursive and recursive CTEs starting with version 8.0. CTEs are defined using the WITH clause and exist only for the duration of the statement that defines them.

Code example (with comments):

WITH RECURSIVE employee_hierarchy AS (                -- Define the CTE, recursive flag allows self‑reference
    SELECT employee_id, manager_id, 1 AS level        -- Anchor member: start with top‑level employees
    FROM employees
    WHERE manager_id IS NULL
    UNION ALL
    SELECT e.employee_id, e.manager_id, eh.level + 1 -- Recursive member: join children to their manager
    FROM employees e
    JOIN employee_hierarchy eh ON e.manager_id = eh.employee_id
)
SELECT employee_id, manager_id, level                -- Use the CTE to list all employees with depth
FROM employee_hierarchy
ORDER BY level, manager_id;                           -- Optional ordering for easier visualization.
*/

/* JavaScript
Topic: JavaScript Proxy for Reactive Objects  

Explanation:  
A Proxy lets you intercept fundamental operations on an object such as property access, assignment, and deletion. By defining handler functions, you can add custom behavior like validation, logging, or automatic updates when data changes. This is useful for building reactive systems where UI automatically reflects state changes. Proxies work with any object, including arrays, and do not require modifying the original object's prototype. They are lightweight and can be composed to create sophisticated data‑binding layers.  

Code example:  
// Original data object  
const state = { count: 0, name: 'Alice' };  

// Handler that reacts to property changes  
const handler = {  
  set(target, prop, value) {  
    console.log(`Property '${prop}' changed from ${target[prop]} to ${value}`);  
    // Update the property on the original object  
    target[prop] = value;  
    // Trigger side‑effects, e.g., re‑render UI (placeholder)  
    // render();  
    return true; // indicate success  
  },  
  get(target, prop) {  
    console.log(`Accessed property '${prop}' with value ${target[prop]}`);  
    return target[prop];  
  }  
};  

// Create a reactive proxy around the state object  
const reactiveState = new Proxy(state, handler);  

// Interacting with the proxy triggers the handler logic  
reactiveState.count = 1;          // Logs change and updates count  
let currentName = reactiveState.name; // Logs access and returns 'Alice'  
*/

/* AI
Topic: Few‑Shot Prompt Engineering with the OpenAI Completion API  

Explanation:  
Few‑shot prompting supplies the model with a small set of example inputs and desired outputs directly in the prompt, teaching it the pattern to follow without fine‑tuning.  
It is especially useful for tasks like text classification, transformation, or data extraction where a full dataset is unavailable.  
By carefully formatting the examples (using clear separators and consistent structure), the model can generalize from just a handful of demonstrations.  
The approach works with both chat‑style (gpt‑4‑turbo) and classic completion models; the latter requires a single string prompt.  
Performance can be tuned by adjusting temperature, max_tokens, and the number of examples included.  

Code example (Python, using the openai library):  
import os  
import openai  

# Load your API key from an environment variable  
openai.api_key = os.getenv("OPENAI_API_KEY")  

def classify_sentiment(text):  
    # Define a few‑shot prompt with two labeled examples and the new input placeholder  
    prompt = (  
        "Classify the sentiment of the following sentences as Positive, Negative, or Neutral.\n\n"  
        "Sentence: I love the new phone I bought!\n"  
        "Sentiment: Positive\n\n"  
        "Sentence: The service was disappointing and slow.\n"  
        "Sentiment: Negative\n\n"  
        f"Sentence: {text}\n"  
        "Sentiment:"  
    )  

    # Call the Completion API (using a classic model like text-davinci-003)  
    response = openai.Completion.create(  
        model="text-davinci-003",  
        prompt=prompt,  
        temperature=0.0,          # deterministic output for classification  
        max_tokens=10,            # short answer expected  
        top_p=1,  
        frequency_penalty=0,  
        presence_penalty=0,  
        stop=["\n"]               # stop at the end of the sentiment label  
    )  

    # Extract and return the sentiment label  
    sentiment = response.choices[0].text.strip()  
    return sentiment  

# Example usage  
example = "The movie had decent visuals but a weak storyline."  
print(f"Input: {example}")  
print("Predicted Sentiment:", classify_sentiment(example))  
*/

