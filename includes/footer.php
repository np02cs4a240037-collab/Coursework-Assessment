<footer class="mt-5 py-4 bg-dark text-white">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5><i class="fas fa-utensils"></i> Food Recipe DB</h5>
                <p class="mb-0">Your culinary companion for delicious recipes</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-white-50">Home</a></li>
                    <li><a href="add_recipe.php" class="text-white-50">Add Recipe</a></li>
                    <li><a href="search.php" class="text-white-50">Search Recipes</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Contact</h5>
                <p class="mb-0"><i class="fas fa-envelope"></i> recipes@fooddb.com</p>
                <p class="mb-0"><i class="fas fa-phone"></i> +1 234 567 8900</p>
            </div>
        </div>
        <hr class="bg-light">
        <div class="row">
            <div class="col-md-6">
                <p class="mb-0">Food Recipe Database &copy; <?php echo date('Y'); ?></p>
            </div>
            <div class="col-md-6 text-end">
                <p class="mb-0">Coursework Assessment - PHP & MySQL</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

function initAutocomplete(inputId, dataUrl) {
    const input = document.getElementById(inputId);
    if (!input) return;
    
    let currentFocus;
    
    input.addEventListener("input", function(e) {
        let val = this.value;
        closeAllLists();
        if (!val || val.length < 2) return false;
        
        fetch(dataUrl + '?q=' + encodeURIComponent(val))
            .then(response => response.json())
            .then(suggestions => {
                closeAllLists();
                if (suggestions.length === 0) return;
                
                const container = document.createElement("DIV");
                container.setAttribute("id", this.id + "autocomplete-list");
                container.setAttribute("class", "autocomplete-items");
                this.parentNode.appendChild(container);
                
                suggestions.forEach(item => {
                    const itemDiv = document.createElement("DIV");
                    const strongMatch = val.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                    const regex = new RegExp(strongMatch, 'gi');
                    const highlighted = item.replace(regex, match => `<strong>${match}</strong>`);
                    
                    itemDiv.innerHTML = highlighted;
                    itemDiv.innerHTML += "<input type='hidden' value='" + item + "'>";
                    
                    itemDiv.addEventListener("click", function(e) {
                        input.value = this.getElementsByTagName("input")[0].value;
                        closeAllLists();
                    });
                    container.appendChild(itemDiv);
                });
            });
    });
    
    input.addEventListener("keydown", function(e) {
        let x = document.getElementById(this.id + "autocomplete-list");
        if (x) x = x.getElementsByTagName("div");
        if (e.keyCode == 40) { 
            currentFocus++;
            addActive(x);
        } else if (e.keyCode == 38) { 
            currentFocus--;
            addActive(x);
        } else if (e.keyCode == 13) { 
            e.preventDefault();
            if (currentFocus > -1 && x) {
                x[currentFocus].click();
            }
        }
    });
    
    function addActive(x) {
        if (!x) return false;
        removeActive(x);
        if (currentFocus >= x.length) currentFocus = 0;
        if (currentFocus < 0) currentFocus = (x.length - 1);
        x[currentFocus].classList.add("autocomplete-active");
    }
    
    function removeActive(x) {
        for (let i = 0; i < x.length; i++) {
            x[i].classList.remove("autocomplete-active");
        }
    }
    
    function closeAllLists(elmnt) {
        const x = document.getElementsByClassName("autocomplete-items");
        for (let i = 0; i < x.length; i++) {
            if (elmnt != x[i] && elmnt != input) {
                x[i].parentNode.removeChild(x[i]);
            }
        }
    }
    
    document.addEventListener("click", function(e) {
        closeAllLists(e.target);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    initAutocomplete('ingredient-search', 'ajax_ingredients.php');
});
</script>
</body>
</html>