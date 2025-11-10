

async function fetchUserData() {
  try {
    const response = await fetch('https://jsonplaceholder.typicode.com/users');

    // Check if the request was successful
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const users = await response.json();
    return users;
  } catch (error) {
    console.error('Error fetching users:', error);
    // You can re-throw the error or return an empty array/null depending on your error handling strategy
    throw error; 
  }
}