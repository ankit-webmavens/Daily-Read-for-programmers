<?php
// 2026-12-02 23:08:06

/* PHP
Topic: PHP Generators (Yield)

Explanation:
Generators allow you to create iterators without building an entire array in memory.  
Using the `yield` keyword, a function can pause its execution and return a value, then resume later.  
This is especially useful for processing large data sets or streams where memory efficiency matters.  
Each call to `yield` produces the next value in the sequence, and the generator maintains its internal state.  
Generators can be used in `foreach` loops just like regular arrays, but they generate values on‑the‑fly.

Code example with comments:
<?php
// Define a generator function that yields numbers from 1 up to $max
function getNumbers(int $max): Generator
{
    for ($i = 1; $i <= $max; $i++) {
        // Yield the current number and pause execution here
        yield $i;
    }
}

// Create a generator instance for numbers 1 through 5
$numbers = getNumbers(5);

// Iterate over the generator; each iteration resumes the function
foreach ($numbers as $number) {
    // Output each yielded number
    echo $number . PHP_EOL;
}
?>
*/

/* Laravel
Topic: Laravel Service Container (IoC Container)

Explanation:  
The Laravel Service Container is the core of the framework’s dependency injection system. It manages class dependencies and performs automatic resolution, allowing you to type‑hint classes in constructors or controller methods. By binding abstractions to concrete implementations, you can swap implementations without changing the consuming code. The container also supports contextual bindings, singleton bindings, and binding callbacks for advanced configuration. Using the container promotes loose coupling, easier testing, and cleaner code organization.

Code Example (app/Providers/AppServiceProvider.php):

public function register()
{
    // Bind an interface to a concrete class so the container can resolve it automatically
    $this->app->bind(
        App\Contracts\PaymentGateway::class,
        App\Services\StripePaymentGateway::class
    );

    // Register a singleton instance; the same object will be returned on each resolution
    $this->app->singleton(
        App\Services\ReportGenerator::class,
        function ($app) {
            // The $app variable is the container itself; you can resolve other services here
            $logger = $app->make(App\Logging\Logger::class);
            return new App\Services\ReportGenerator($logger);
        }
    );

    // Contextual binding: when FooController needs a PaymentGateway, give it a different implementation
    $this->app->when(App\Http\Controllers\FooController::class)
              ->needs(App\Contracts\PaymentGateway::class)
              ->give(App\Services\PayPalPaymentGateway::class);
}

// Usage in a controller (app/Http/Controllers/OrderController.php):

use App\Contracts\PaymentGateway;

class OrderController extends Controller
{
    protected $gateway;

    // The container automatically injects the bound implementation (StripePaymentGateway)
    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function store(Request $request)
    {
        // Use the injected payment gateway to process a payment
        $this->gateway->charge($request->user(), $request->amount);
        // ...
    }
}
*/

/* MySQL
Topic: Recursive Common Table Expressions (CTEs) for Hierarchical Data

Explanation:  
A recursive CTE allows you to query hierarchical or tree‑structured data in a single SELECT statement. The CTE is defined with an initial (anchor) query that returns the top‑level rows, followed by a UNION ALL with a recursive query that references the CTE itself to retrieve child rows. MySQL evaluates the recursive part repeatedly until no new rows are produced, enabling you to traverse any depth of the hierarchy. This technique is useful for organizational charts, category trees, bill‑of‑materials, and adjacency‑list models. Proper indexing on the parent‑key column is important for performance, especially with large hierarchies.

Code example (employees table with id, name, manager_id):

-- Sample data creation
CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    manager_id INT NULL,
    FOREIGN KEY (manager_id) REFERENCES employees(id)
);

INSERT INTO employees (id, name, manager_id) VALUES
(1, 'Alice', NULL),      -- top‑level manager
(2, 'Bob', 1),
(3, 'Carol', 1),
(4, 'Dave', 2),
(5, 'Eve', 2),
(6, 'Frank', 3);

-- Recursive CTE to list each employee with their management chain depth
WITH RECURSIVE emp_hierarchy AS (
    -- Anchor member: start with top‑level managers (no manager_id)
    SELECT
        id,
        name,
        manager_id,
        1 AS level      -- root level
    FROM employees
    WHERE manager_id IS NULL

    UNION ALL

    -- Recursive member: join children to their parent rows from the CTE
    SELECT
        e.id,
        e.name,
        e.manager_id,
        eh.level + 1 AS level
    FROM employees e
    INNER JOIN emp_hierarchy eh ON e.manager_id = eh.id
)
SELECT
    id,
    name,
    manager_id,
    level
FROM emp_hierarchy
ORDER BY level, manager_id, id;   -- results show hierarchy depth from top to bottom  
*/

/* JavaScript
Topic: Closures in JavaScript  

Explanation:  
A closure is a function that retains access to the variables of its outer (enclosing) function even after that outer function has finished executing.  
Closures enable data encapsulation, allowing private state that cannot be accessed directly from the outside.  
They are created every time a function is defined, capturing the lexical environment at that moment.  
Common uses include function factories, memoization, and managing asynchronous callbacks.  
Understanding closures is essential for writing modular, maintainable JavaScript code.  

Code example:  

function makeCounter(initialValue) {                // outer function receives an initial value  
    let count = initialValue;                      // private variable, not exposed directly  

    return function step(increment) {              // inner function forms a closure over count  
        count += increment;                        // can read and modify the captured variable  
        console.log('Current count:', count);     // side effect to show the result  
        return count;                             // returns the updated count  
    };                                             // the inner function is returned and kept alive  
}                                                  // end of outer function  

// Create two independent counters using the same factory function  
const counterA = makeCounter(0);                   
const counterB = makeCounter(10);                  

counterA(5);   // prints "Current count: 5", returns 5  
counterA(2);   // prints "Current count: 7", returns 7  

counterB(3);   // prints "Current count: 13", returns 13  
counterB(-2);  // prints "Current count: 11", returns 11  

// The two counters maintain separate private 'count' variables because each closure captures its own lexical environment.
*/

/* AI
Topic: Few-Shot Prompt Engineering with the OpenAI Chat Completion API  

Explanation:  
Few-shot prompting provides the model with a small set of example interactions to guide its behavior without fine‑tuning. By embedding a few input‑output pairs in the system or user message, you can shape the style, format, or domain knowledge the model uses. This technique is especially useful when you need consistent output formats, such as JSON logs or markdown tables. It works across all GPT‑4 models and can be combined with temperature control for deterministic results. Careful selection of examples reduces hallucinations and improves relevance to the task.

Code example (Python, using openai library):  
import os  
import openai  

# Load your API key from an environment variable  
openai.api_key = os.getenv("OPENAI_API_KEY")  

# Define a few-shot prompt: two examples of a user asking for a summary and the desired JSON response  
few_shot = """User: Summarize the plot of 'Pride and Prejudice' in one sentence.  
Assistant: {"summary": "A spirited young woman navigates love and social expectations in Regency England."}  

User: Summarize the plot of 'The Great Gatsby' in one sentence.  
Assistant: {"summary": "A mysterious millionaire's lavish parties mask his obsessive longing for a lost love."}  

User: Summarize the plot of 'To Kill a Mockingbird' in one sentence."""  

response = openai.ChatCompletion.create(  
    model="gpt-4o-mini",  
    messages=[{"role": "system", "content": "You are a concise summarizer that always returns JSON."},  
              {"role": "user", "content": few_shot}],  
    temperature=0,          # deterministic output  
    max_tokens=100,  
)  

# Extract and print the assistant's JSON answer  
assistant_message = response["choices"][0]["message"]["content"]  
print(assistant_message)   # Expected: {"summary": "A young lawyer defends a Black man in the racially charged Deep South, exposing deep prejudice."}
*/

