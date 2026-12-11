<?php
// 2026-12-11 16:55:19

/* PHP
Topic: PHP Generators

Explanation:  
Generators allow you to create iterators without building an entire class that implements the Iterator interface.  
They use the yield keyword to return values one at a time, preserving the function’s state between calls.  
This approach reduces memory usage when working with large data sets because only a single value is kept in memory at any moment.  
Generators are especially useful for reading large files, streaming database results, or implementing infinite sequences.  
They can also receive input via send() and be closed early with return or throw() for more advanced control flows.

Code example:
<?php
// A simple generator that yields the squares of numbers from 1 to $limit
function squareNumbers(int $limit): Generator {
    for ($i = 1; $i <= $limit; $i++) {
        // yield returns the current value and pauses execution
        yield $i => $i * $i;
    }
}

// Using the generator
foreach (squareNumbers(5) as $number => $square) {
    // The loop receives each key/value pair without loading all at once
    echo "Number {$number} squared is {$square}\n";
}

// Demonstrating early termination to save resources
$gen = squareNumbers(1000000);
foreach ($gen as $num => $sq) {
    if ($num > 3) {
        // Stop after the first three results
        break;
    }
    echo "Num {$num}, Square {$sq}\n";
}
?>
*/

/* Laravel
Topic: Laravel Form Request Validation  

Explanation:  
Form Request Validation separates validation logic from controller methods, keeping them clean and focused on handling the request.  
You generate a custom request class that defines authorization rules and validation rules for incoming data.  
When the request class is type‑hinted in a controller method, Laravel automatically validates the request before the method runs.  
If validation fails, Laravel redirects back with error messages, while a successful validation provides a validated data array.  
Using Form Requests also allows you to centralize custom messages, attribute names, and even conditional validation logic.  

Code example:  

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// This class handles validation for creating a new blog post
class StorePostRequest extends FormRequest
{
    // Determine if the user is authorized to make this request
    public function authorize()
    {
        // You can add any permission checks here; true allows all authenticated users
        return auth()->check();
    }

    // Define the validation rules that apply to the request data
    public function rules()
    {
        return [
            'title'   => 'required|string|max:255',
            'body'    => 'required|string',
            'tags'    => 'array',
            'tags.*'  => 'integer|exists:tags,id',
        ];
    }

    // Optional: customize error messages for specific fields
    public function messages()
    {
        return [
            'title.required' => 'A title is required for the post.',
            'body.required'  => 'Please provide the body content.',
        ];
    }
}

// In a controller you type‑hint the request to trigger validation automatically
namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;

class PostController extends Controller
{
    // Store a new blog post
    public function store(StorePostRequest $request)
    {
        // At this point the request has already been validated
        $validated = $request->validated(); // returns only the validated fields

        // Create the post using mass assignment
        $post = Post::create([
            'title' => $validated['title'],
            'body'  => $validated['body'],
            'user_id' => auth()->id(),
        ]);

        // Sync tags if they were provided
        if (isset($validated['tags'])) {
            $post->tags()->sync($validated['tags']);
        }

        // Redirect or return response
        return redirect()->route('posts.show', $post)->with('status', 'Post created successfully!');
    }
}
*/

/* MySQL
Topic: Common Table Expressions (CTEs) and Recursive Queries

Explanation:
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement.  
CTEs are defined using the WITH clause and improve query readability by breaking complex logic into named subqueries.  
Recursive CTEs allow you to query hierarchical data such as organizational charts, bill‑of‑materials, or date ranges.  
The recursive part consists of an anchor member (the base case) and a recursive member that references the CTE itself.  
A UNION ALL (or UNION) combines the anchor and recursive results, and the recursion stops when the recursive member returns no rows.  

Code Example (MySQL 8.0+):

-- Create a sample table to hold employee hierarchy
CREATE TABLE employees (
    emp_id INT PRIMARY KEY,
    name VARCHAR(50),
    manager_id INT NULL   -- NULL for top‑level manager
);

-- Insert sample data
INSERT INTO employees (emp_id, name, manager_id) VALUES
(1, 'Alice', NULL),      -- CEO
(2, 'Bob', 1),
(3, 'Carol', 1),
(4, 'Dave', 2),
(5, 'Eve', 2),
(6, 'Frank', 3);

-- Recursive CTE to list each employee with their chain of managers
WITH RECURSIVE emp_hierarchy AS (
    -- Anchor member: start with top‑level employees (no manager)
    SELECT emp_id,
           name,
           manager_id,
           CAST(name AS CHAR(200)) AS path,
           0 AS level
    FROM employees
    WHERE manager_id IS NULL

    UNION ALL

    -- Recursive member: join employees to their managers
    SELECT e.emp_id,
           e.name,
           e.manager_id,
           CONCAT(h.path, ' -> ', e.name) AS path,
           h.level + 1 AS level
    FROM employees e
    JOIN emp_hierarchy h ON e.manager_id = h.emp_id
)
SELECT emp_id,
       name,
       manager_id,
       path,
       level
FROM emp_hierarchy
ORDER BY level, emp_id;
*/

/* JavaScript
Topic: Closures in JavaScript

Explanation:
A closure is created when an inner function accesses variables from its outer (enclosing) function after the outer function has finished executing.  
The inner function retains a reference to the outer scope’s variables, forming a persistent lexical environment.  
Closures enable data encapsulation, allowing private state that cannot be accessed directly from outside.  
They are widely used for function factories, memoization, and maintaining state in asynchronous callbacks.  
Understanding closures is essential for mastering scope, memory management, and functional patterns in JavaScript.

Code example:
// Outer function defines a private variable and returns an inner function
function makeCounter(initialValue) {
    let count = initialValue;               // private variable, not exposed directly

    // The returned function forms a closure over `count`
    return function () {
        count += 1;                         // modifies the captured variable
        console.log('Current count:', count);
    };
}

// Create two independent counters using the closure
const counterA = makeCounter(0);
const counterB = makeCounter(10);

counterA();   // Output: Current count: 1
counterA();   // Output: Current count: 2
counterB();   // Output: Current count: 11
counterA();   // Output: Current count: 3

// Even though makeCounter has finished executing, the inner functions
// still retain access to their own `count` variables through closures.
*/

/* AI
Topic: Retrieval‑Augmented Generation (RAG) for Code Assistance with OpenAI’s API  

Explanation:  
Retrieval‑Augmented Generation combines a large language model with an external knowledge base, letting the model cite up‑to‑date or domain‑specific information instead of relying solely on its frozen parameters. In a programming context, RAG can fetch relevant code snippets, API docs, or error‑message explanations from a vector store and prepend them to the user prompt. This approach improves answer accuracy, reduces hallucinations, and allows rapid incorporation of new libraries without retraining the model. The workflow typically involves: (1) embedding the query, (2) performing a similarity search in a vector database, (3) constructing a prompt that includes the retrieved texts, and (4) calling the language model. Below is a minimal Python example using the OpenAI API and the open‑source FAISS library for vector search.  

Code example (Python):  

import os  
import json  
import openai  
import numpy as np  
import faiss  

# Load OpenAI API key from environment  
openai.api_key = os.getenv("OPENAI_API_KEY")  

# ---------- Step 1: Prepare a simple in‑memory vector store ----------
# Sample documents: short descriptions of common Python standard‑library modules  
docs = [  
    "os: provides a portable way of using operating system dependent functionality such as file handling and environment variables.",  
    "json: parses JSON strings into Python objects and serializes Python objects to JSON.",  
    "re: offers regular‑expression matching operations for string searching and manipulation.",  
    "datetime: supplies classes for manipulating dates and times, including timezone handling.",  
]  

# Generate embeddings for each document using OpenAI’s text‑embedding‑ada‑002 model  
def embed(text):  
    resp = openai.Embedding.create(model="text-embedding-ada-002", input=text)  
    return np.array(resp["data"][0]["embedding"], dtype=np.float32)  

doc_embeddings = np.stack([embed(d) for d in docs])  

# Build a FAISS index (inner product for cosine similarity after normalisation)  
dim = doc_embeddings.shape[1]  
index = faiss.IndexFlatIP(dim)  
# Normalise vectors to unit length for cosine similarity  
doc_embeddings = doc_embeddings / np.linalg.norm(doc_embeddings, axis=1, keepdims=True)  
index.add(doc_embeddings)  

# ---------- Step 2: Retrieve relevant docs for a user query ----------
def retrieve(query, k=2):  
    q_vec = embed(query)  
    q_vec = q_vec / np.linalg.norm(q_vec)  # normalise  
    distances, ids = index.search(np.expand_dims(q_vec, axis=0), k)  
    return [docs[i] for i in ids[0]]  

# ---------- Step 3: Construct prompt with retrieved context ----------
def build_prompt(user_query):  
    context = retrieve(user_query)  
    intro = "You are an expert Python assistant. Use the following retrieved information to answer the question.\n\n"  
    context_block = "\n---\n".join(context) + "\n---\n\n"  
    return intro + context_block + "Question: " + user_query  

# ---------- Step 4: Call the LLM ----------
def answer_query(user_query):  
    prompt = build_prompt(user_query)  
    response = openai.ChatCompletion.create(  
        model="gpt-4o-mini",  
        messages=[{"role": "user", "content": prompt}],  
        temperature=0.2,  
        max_tokens=300  
    )  
    return response["choices"][0]["message"]["content"]  

# Example usage  
query = "How do I list all files in a directory and filter only .txt files?"  
print(answer_query(query))  

# The assistant will combine its knowledge of the 'os' module (retrieved from the vector store) with its own reasoning to produce a concise, correct code snippet.  
*/

