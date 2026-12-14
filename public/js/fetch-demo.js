const API = "https://jsonplaceholder.typicode.com";

async function demoGet() {
    try {
        const response = await fetch(`${API}/posts/1`);
        if (!response.ok) {
            throw new Error("Server returned " + response.status);
        }
        const post = await response.json();
        console.log("GET post:", post);
    } catch (error) {
        console.log("Something went wrong:", error.message);
    }
}

async function demoPost() {
    const response = await fetch(`${API}/posts`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            title: "Hello",
            body: "My first post",
            userId: 1,
        }),
    });
    console.log("POST status:", response.status);
    console.log("POST result:", await response.json());
}

async function demoAbort() {
    const controller = new AbortController();
    const promise = fetch(`${API}/posts/1`, { signal: controller.signal });
    controller.abort();
    try {
        await promise;
    } catch (error) {
        console.log("Aborted error name:", error.name);
    }
}
