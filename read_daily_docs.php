<?php
// 2026-12-07 10:18:10

/* PHP
PHP Topic: Generators (using yield)

Explanation:  
Generators allow a function to produce a sequence of values over time without building an entire array in memory.  
When the function encounters the yield keyword, it returns the yielded value and pauses its execution state.  
On the next iteration, execution resumes right after the previous yield, preserving local variables and the call stack.  
This is especially useful for processing large data sets, reading files line‑by‑line, or streaming results from a database.  
Generators improve performance and reduce memory consumption compared to returning full collections.

Code example (with inline comments):

<?php
// A generator that yields each line of a text file
function readLines(string $filePath): Generator
{
    $handle = fopen($filePath, 'r');           // Open the file for reading
    if ($handle === false) {
        throw new RuntimeException('Cannot open file.');
    }

    try {
        while (($line = fgets($handle)) !== false) {
            yield rtrim($line, "\r\n");      // Yield the current line (trim line endings)
        }
    } finally {
        fclose($handle);                     // Ensure the file is closed even if iteration stops early
    }
}

// Using the generator
foreach (readLines('large_log.txt') as $lineNumber => $text) {
    // $lineNumber is zero‑based index provided automatically by foreach
    echo "Line " . ($lineNumber + 1) . ": " . $text . PHP_EOL;
    // You could add a break condition here to stop early without reading the whole file
}
?>
*/

/* Laravel
Laravel Service Container & Dependency Injection

The Laravel service container is a powerful tool that manages class dependencies and performs automatic resolution. It allows you to bind interfaces to concrete implementations, making your code loosely coupled and easier to test. By type‑hinting dependencies in class constructors, Laravel automatically injects the appropriate objects. This mechanism centralizes configuration and promotes the SOLID principles, especially the Dependency Inversion Principle. Using the container, you can swap implementations without changing the consuming code, which is ideal for mock testing or feature toggles.

Example:

// app/Contracts/PaymentGateway.php
namespace App\Contracts;
interface PaymentGateway {
    public function charge(float $amount);
}

// app/Services/StripePaymentGateway.php
namespace App\Services;
use App\Contracts\PaymentGateway;
class StripePaymentGateway implements PaymentGateway {
    public function charge(float $amount) {
        // Logic to charge via Stripe API
        return "Charged {$amount} using Stripe.";
    }
}

// app/Providers/AppServiceProvider.php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use App\Contracts\PaymentGateway;
use App\Services\StripePaymentGateway;
class AppServiceProvider extends ServiceProvider {
    public function register() {
        // Bind the interface to the concrete class
        $this->app->bind(PaymentGateway::class, StripePaymentGateway::class);
    }
}

// app/Http/Controllers/OrderController.php
namespace App\Http\Controllers;
use App\Contracts\PaymentGateway;
use Illuminate\Http\Request;
class OrderController extends Controller {
    protected $paymentGateway;
    // The service container injects the bound implementation automatically
    public function __construct(PaymentGateway $paymentGateway) {
        $this->paymentGateway = $paymentGateway;
    }
    public function store(Request $request) {
        $amount = $request->input('total');
        $result = $this->paymentGateway->charge($amount);
        return response()->json(['message' => $result]);
    }
}
*/

/* MySQL
Topic: Recursive Common Table Expressions (CTE) for Hierarchical Queries

Explanation:  
A recursive CTE lets you query hierarchical or tree‑structured data in a single SELECT statement.  
It consists of an anchor member (the base rows) and a recursive member that repeatedly joins the CTE to the underlying table.  
MySQL evaluates the recursive member until no new rows are produced, allowing you to walk parent‑child relationships of arbitrary depth.  
You can limit recursion depth with the MAX_RECURSION_DEPTH option or by adding a termination condition.  
Recursive CTEs are useful for organizational charts, category trees, bill‑of‑materials, and graph traversals.

Code example (employees table: id, name, manager_id):

-- Anchor member: start with top‑level employees (no manager)  
WITH RECURSIVE emp_hierarchy AS (  
    SELECT  
        id,  
        name,  
        manager_id,  
        1 AS level   -- root level  
    FROM employees  
    WHERE manager_id IS NULL  

    UNION ALL  

    -- Recursive member: attach direct reports to the current hierarchy  
    SELECT  
        e.id,  
        e.name,  
        e.manager_id,  
        eh.level + 1 AS level   -- increment depth  
    FROM employees e  
    JOIN emp_hierarchy eh ON e.manager_id = eh.id  
)  
SELECT  
    id, name, manager_id, level  
FROM emp_hierarchy  
ORDER BY level, manager_id;   -- show hierarchy ordered by depth and manager  
*/

/* JavaScript
Topic: Closures in JavaScript  

Explanation:  
- A closure is a function that retains access to its lexical environment even after the outer function has finished executing.  
- This means the inner function can read and modify variables declared in the outer scope.  
- Closures are created every time a function is created, allowing private state and data encapsulation.  
- They are widely used for factories, event handlers, and maintaining state between calls.  
- Understanding closures helps avoid common pitfalls such as unintentionally sharing mutable state.

Code example with comments:  
function makeCounter() {  
    let count = 0;                     // private variable, not accessible from outside  
    return function() {                // inner function forms a closure over count  
        // each call increments and returns the current count  
        count++;  
        return count;  
    };  
}  

const counter = makeCounter();          // counter now holds the closure  
console.log(counter()); // 1  
console.log(counter()); // 2  
console.log(counter()); // 3   (the private count variable persists across calls)
*/

/* AI
Topic: Prompt Engineering for Few‑Shot Text Classification with OpenAI’s Chat Completion API  

Explanation:  
Few‑shot prompting lets you teach a language model a new classification task by providing a handful of labeled examples directly in the prompt. By carefully formatting the prompt (e.g., using a consistent “Input → Output” pattern), the model can infer the desired mapping without any fine‑tuning. This approach is rapid, requires no additional training data, and works well for tasks where you have only a few examples. The key is to keep the examples clear, maintain the same style for all, and include an explicit instruction that the model should return only the label. Below is a Python snippet that builds such a prompt and calls the OpenAI API to classify new sentences.

```python
import os
import openai

# Load your OpenAI API key from an environment variable
openai.api_key = os.getenv("OPENAI_API_KEY")

def build_few_shot_prompt(examples, new_input):
    """
    Construct a prompt for few‑shot classification.
    Each example is a tuple (text, label).
    The prompt follows the pattern:
    Text: <text>
    Sentiment: <label>
    """
    prompt = "Classify the sentiment of the following sentences as Positive, Negative, or Neutral.\n\n"
    for text, label in examples:
        prompt += f"Text: {text}\nSentiment: {label}\n\n"
    prompt += f"Text: {new_input}\nSentiment:"
    return prompt

# Few‑shot examples (you can adjust or add more)
few_shot_examples = [
    ("I love this product, it works great!", "Positive"),
    ("The service was terrible and slow.", "Negative"),
    ("It arrived on time, nothing special.", "Neutral")
]

# New sentence to classify
new_sentence = "The movie was okay, not the best but not the worst."

# Build the prompt
prompt_text = build_few_shot_prompt(few_shot_examples, new_sentence)

# Call the Chat Completion endpoint with a system prompt that enforces a short answer
response = openai.ChatCompletion.create(
    model="gpt-4o-mini",
    messages=[
        {"role": "system", "content": "You are a concise classifier. Respond with only the label."},
        {"role": "user", "content": prompt_text}
    ],
    temperature=0.0,   # deterministic output
    max_tokens=5       # enough for a single word label
)

# Extract and print the predicted label
predicted_label = response.choices[0].message.content.strip()
print(f"Predicted Sentiment: {predicted_label}")
```
*/

