
 document.addEventListener('click', async (e) => {
    // quand le btn 'supprimer' est cliqué on cherche la class qui lui est associé (si c'est bien le bon bouton)
    const btn = e.target.closest('.delete-button');
    if(!btn) return; // arrete le code pour ne pas supprimer si ce n'est pas le bon btn qui a été cliqué

    const id = btn.dataset.id || btn.id; // recupere l'id du btn 
    if(!id) return;

    const confirmed = confirm('Are you sure you want to delete this learner?');
        if (confirmed) {  

            const response = await fetch('/learner/delete', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + encodeURIComponent(id) // securise l'envoie des données
            });

            const result = await response.json();
            
            if (result.success) {
                window.location.href = '/learners';
            } else {
                alert('Error deleting learner: ' + result.message);
            }
        }
    
 })
