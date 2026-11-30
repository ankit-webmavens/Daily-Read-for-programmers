<?php
// 2026-11-30 10:18:16

/* PHP
Topic: PHP Traits – Reusable Method Collections

Explanation:
- Traits allow you to compose reusable sets of methods that can be inserted into multiple classes, avoiding duplication without using inheritance.
- They are especially useful when different classes need the same functionality but do not share a common parent.
- A trait can contain properties, methods, and even abstract method declarations that the using class must implement.
- Traits can use other traits, and conflicts between methods from multiple traits are resolved with the `insteadof` and `as` operators.
- Using traits keeps code DRY and makes it easier to maintain shared behavior across unrelated class hierarchies.

Code Example (with comments):

<?php
// Define a reusable trait that provides logging capability
trait Logger {
    // Log a message with a timestamp
    public function log(string $message): void {
        $time = date('Y-m-d H:i:s');
        echo "[{$time}] {$message}\n";
    }
}

// Another trait that adds error handling methods
trait ErrorHandler {
    // Store the last error message
    protected $lastError = '';

    // Record an error and optionally log it
    public function setError(string $error, bool $log = true): void {
        $this->lastError = $error;
        if ($log) {
            $this->log("Error: {$error}");
        }
    }

    // Retrieve the last recorded error
    public function getError(): string {
        return $this->lastError;
    }
}

// A class that needs both logging and error handling
class FileProcessor {
    // Include both traits
    use Logger, ErrorHandler;

    // Process a file and demonstrate trait usage
    public function process(string $filename): void {
        if (!file_exists($filename)) {
            $this->setError("File not found: {$filename}");
            return;
        }

        $this->log("Processing file: {$filename}");
        // ... additional processing logic ...
        $this->log("Finished processing {$filename}");
    }
}

// Example usage
$processor = new FileProcessor();
$processor->process('data.txt');   // Will log error if file missing
$processor->process('existing.txt'); // Will log start and finish messages
?>
*/

/* Laravel
Topic: Eloquent Polymorphic Relationships  

Explanation:  
Laravel’s polymorphic relationships let a model belong to more than one other model on a single association. This is useful for features like comments, tags, or images that can be attached to multiple entity types (e.g., posts, videos, products). The relationship is defined by three database columns: the related model’s ID, the related model’s type, and a foreign key on the owning model. Laravel automatically resolves the correct model class at runtime based on the stored type. Setting up the relationship requires defining methods on both the parent models and the child model, then using the morphMany or morphTo methods to query or create related records.

Code example with comments:  

// Migration for the comments table  
Schema::create('comments', function ($table) {  
    $table->id();  
    $table->text('body');  
    $table->unsignedBigInteger('commentable_id');   // ID of the related model  
    $table->string('commentable_type');            // Class name of the related model  
    $table->timestamps();  
});  

// Post model – a post can have many comments  
class Post extends Model {  
    public function comments() {  
        // morphMany defines a one‑to‑many polymorphic relation  
        return $this->morphMany(Comment::class, 'commentable');  
    }  
}  

// Video model – a video can also have many comments  
class Video extends Model {  
    public function comments() {  
        return $this->morphMany(Comment::class, 'commentable');  
    }  
}  

// Comment model – belongs to either a post or a video  
class Comment extends Model {  
    public function commentable() {  
        // morphTo tells Laravel to resolve the related model dynamically  
        return $this->morphTo();  
    }  
}  

// Using the polymorphic relationship in a controller  
// Adding a comment to a post  
$post = Post::find(1);  
$post->comments()->create(['body' => 'Great article!']);  

// Adding a comment to a video  
$video = Video::find(5);  
$video->comments()->create(['body' => 'Awesome tutorial!']);  

// Retrieving the owner of a comment  
$comment = Comment::find(10);  
$owner = $comment->commentable;   // Returns either a Post or Video instance  

// Getting all comments for a post  
$postComments = $post->comments; // Collection of Comment objects.  
*/

/* MySQL
Topic: Common Table Expressions (CTE) and Recursive Queries

Explanation:  
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement.  
CTEs are defined using the WITH clause and can improve readability by breaking complex queries into logical building blocks.  
When a CTE references itself, it becomes a recursive CTE, which is useful for traversing hierarchical data such as organizational charts or tree structures.  
Recursive CTEs consist of an anchor member (the starting row set) and a recursive member that repeatedly joins the previous result set until a termination condition is met.  
MySQL supports both non‑recursive and recursive CTEs starting from version 8.0, allowing you to write concise, set‑based logic without relying on procedural loops.  

Code example (recursive CTE to list all descendants of a manager in an employee table):  

-- Assume a table employees(id INT PRIMARY KEY, name VARCHAR(50), manager_id INT NULL)  
WITH RECURSIVE subordinates AS (  
    -- Anchor member: start with the manager whose sub‑tree we want  
    SELECT id, name, manager_id, 1 AS level  
    FROM employees  
    WHERE id = 3  -- replace 3 with the manager's id  

    UNION ALL  

    -- Recursive member: find employees whose manager_id matches any id already in the CTE  
    SELECT e.id, e.name, e.manager_id, s.level + 1  
    FROM employees e  
    INNER JOIN subordinates s ON e.manager_id = s.id  
)  
SELECT id, name, manager_id, level  
FROM subordinates  
ORDER BY level, name;  
*/

/* JavaScript
Topic: Closures in JavaScript  

Explanation:  
A closure is a function that retains access to the variables of its outer (enclosing) function even after that outer function has finished executing. This allows the inner function to remember the environment in which it was created, enabling data privacy and function factories. Closures are created automatically whenever a function is defined inside another function. They are fundamental for patterns like memoization, currying, and module encapsulation. Understanding closures helps avoid common pitfalls with asynchronous code and variable scoping.

Code example with comments:  
function makeCounter() {                // outer function creates a private variable
    let count = 0;                       // this variable is not directly accessible outside
    return function() {                  // the inner function forms a closure over count
        count += 1;                       // it can read and modify count each call
        return count;                     // returns the updated count
    };
}

const counterA = makeCounter();          // each call to makeCounter gets its own closure
console.log(counterA()); // 1
console.log(counterA()); // 2

const counterB = makeCounter();          // a separate counter with its own independent count
console.log(counterB()); // 1
console.log(counterA()); // 3   // counterA continues where it left off, showing closure persistence.
*/

/* AI
Topic: Few‑Shot Prompt Engineering with the OpenAI Chat Completion API  

Explanation:  
Few‑shot prompting demonstrates how a single well‑crafted prompt can teach a language model to perform a new task without fine‑tuning. By including a few example input‑output pairs inside the user message, the model infers the pattern and applies it to subsequent inputs. This technique works best with clear delimiters, consistent formatting, and a brief instruction that sets the context. It is useful for tasks such as classification, data extraction, or code generation when you need rapid prototyping. The approach can be combined with temperature control to balance creativity and determinism.  

Code example (Python, using the `openai` library):  

import os  
import openai  

# Load your OpenAI API key from an environment variable  
openai.api_key = os.getenv("OPENAI_API_KEY")  

# Define a few‑shot prompt that teaches the model to classify sentiment  
prompt = """You are an assistant that classifies the sentiment of short sentences.  
Return only "Positive", "Negative", or "Neutral".  

Example 1:  
Input: I love the new design of the website!  
Output: Positive  

Example 2:  
Input: The product arrived late and was broken.  
Output: Negative  

Now classify the following sentence:  
Input: {user_input}  
Output:"""  

def classify_sentiment(user_input: str) -> str:  
    # Insert the user sentence into the template  
    filled_prompt = prompt.format(user_input=user_input)  

    # Call the Chat Completion endpoint with a deterministic setting (temp=0)  
    response = openai.ChatCompletion.create(  
        model="gpt-4o-mini",  
        messages=[{"role": "user", "content": filled_prompt}],  
        temperature=0,  
        max_tokens=5,  
        top_p=1.0,  
        n=1,  
    )  

    # Extract the model's raw answer and strip whitespace  
    sentiment = response.choices[0].message.content.strip()  
    return sentiment  

# Example usage  
print(classify_sentiment("The movie was okay, not great but not terrible."))   # Expected: Neutral  
*/

