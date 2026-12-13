function findCenter() {
  const zip = document.getElementById("zipInput").value.trim();
  const results = document.getElementById("results");

  // Mock data for demo purposes
  const centers = {
    "10001": "GreenTech Recycling – 123 Main St, New York, NY",
    "94105": "Bay Area E-Cycle – 456 Market St, San Francisco, CA",
    "60601": "EcoElectronics – 789 Lake Shore Dr, Chicago, IL"
  };

  if (centers[zip]) {
    results.innerHTML = `<p><strong>Nearby Center:</strong> ${centers[zip]}</p>`;
  } else {
    results.innerHTML = "<p>No centers found for this ZIP code.</p>";
  }
}
