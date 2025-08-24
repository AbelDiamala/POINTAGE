// verifier_qr.js
document.addEventListener('DOMContentLoaded', function () {
    let historyList = [];

    function showModal(agentInfo, status, message) {
        const overlay = document.createElement('div');
        overlay.style.position = 'fixed';
        overlay.style.inset = '0';
        overlay.style.background = 'rgba(0,0,0,0.5)';
        overlay.style.display = 'flex';
        overlay.style.alignItems = 'center';
        overlay.style.justifyContent = 'center';
        overlay.style.zIndex = 9999;

        const container = document.createElement('div');
        container.style.background = 'white';
        container.style.borderRadius = '20px';
        container.style.boxShadow = '0 20px 40px rgba(0,0,0,0.1)';
        container.style.maxWidth = '450px';
        container.style.width = '90%';
        container.style.overflow = 'hidden';
        container.style.fontFamily = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";

        // Header
        const header = document.createElement('div');
        header.style.background = status === 'present' ? 'linear-gradient(135deg, #28a745, #20c997)'
                        : status === 'deja_pointé' ? 'linear-gradient(135deg, #ffc107, #ffb02e)'
                        : 'linear-gradient(135deg, #dc3545, #e74c3c)';
        header.style.padding = '15px 20px';
        header.style.textAlign = 'center';
        header.style.color = 'white';

        const icon = document.createElement('div');
        icon.style.width = '60px';
        icon.style.height = '60px';
        icon.style.background = 'rgba(255,255,255,0.2)';
        icon.style.borderRadius = '50%';
        icon.style.margin = '0 auto 10px';
        icon.style.display = 'flex';
        icon.style.alignItems = 'center';
        icon.style.justifyContent = 'center';
        icon.style.fontSize = '30px';
        icon.innerText = status === 'present' ? '✓' : status === 'deja_pointé' ? '⚠' : '✗';

        const title = document.createElement('h1');
        title.style.fontSize = '20px';
        title.style.fontWeight = '600';
        title.style.marginBottom = '5px';
        title.innerText = status === 'present' ? 'Pointage Confirmé'
                          : status === 'deja_pointé' ? 'Déjà pointé'
                          : 'QR Non Reconnu';

        const subtitle = document.createElement('p');
        subtitle.style.fontSize = '14px';
        subtitle.style.opacity = '0.9';
        subtitle.innerText = message || (status === 'present' ?
            'Votre présence a été enregistrée avec succès' : 'Veuillez vérifier le QR');

        header.appendChild(icon);
        header.appendChild(title);
        header.appendChild(subtitle);

        // Content
        const contentDiv = document.createElement('div');
        contentDiv.style.padding = '20px';

        if ((status === 'present' || status === 'deja_pointé') && agentInfo) {
            const fields = [
                { label: 'Nom et Prénom', value: `${agentInfo.nom} ${agentInfo.prenoms}` },
                { label: 'Matricule', value: agentInfo.matricule },
                { label: 'Département', value: agentInfo.poste || '-' },
                { label: 'Statut', value: status === 'present' ? 'PRÉSENT' : 'DÉJÀ POINTÉ' }
            ];

            if (status === 'deja_pointé' && agentInfo.heure_arrivee) {
                fields.push({ label: 'Heure de pointage', value: agentInfo.heure_arrivee });
            }

            fields.forEach(f => {
                const section = document.createElement('div');
                section.style.marginBottom = '15px';

                const label = document.createElement('div');
                label.style.fontSize = '14px';
                label.style.color = '#6c757d';
                label.style.marginBottom = '5px';
                label.style.fontWeight = '500';
                label.style.textTransform = 'uppercase';
                label.style.letterSpacing = '0.5px';
                label.innerText = f.label;

                const value = document.createElement('div');
                value.style.fontSize = '16px';
                value.style.color = '#2c3e50';
                value.style.fontWeight = '600';
                if (f.label === 'Statut') {
                    const color = status === 'present' ? '#28a745' : '#ffc107';
                    value.innerHTML = `<span style="display:inline-block;padding:5px 10px;background:linear-gradient(135deg, ${color}, ${color});color:white;border-radius:15px;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">${f.value}</span>`;
                } else {
                    value.innerText = f.value;
                }

                section.appendChild(label);
                section.appendChild(value);
                contentDiv.appendChild(section);
            });
        }

        container.appendChild(header);
        container.appendChild(contentDiv);
        overlay.appendChild(container);
        document.body.appendChild(overlay);

        setTimeout(() => {
            overlay.remove();
            const input = document.getElementById('qrValue');
            input.value = '';
            input.style.backgroundColor = '#0C1230';
            input.style.color = '#e9ecf5';
        }, 3000);
    }

    function verifyQR(code) {
        fetch(`/verifier-qr?code=${encodeURIComponent(code)}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            if(data.status === 'present' || data.status === 'deja_pointé') {
                showModal(data.agent, data.status, data.message);
            } else {
                showModal(null, 'inconnu', data.message);
            }

            // Mise à jour de l'historique avec infos agent si présent ou déjà pointé
            const now = new Date().toLocaleTimeString();
            let displayText = '';
            let tagColor = ''; // couleur du tag
            if(data.agent && (data.status === 'present' || data.status === 'deja_pointé')) {
                displayText = `${data.agent.nom} ${data.agent.prenoms} (${data.agent.matricule})`;
            } else {
                displayText = code;
            }



            // Définir la couleur du tag selon le statut
            switch(data.status) {
            case 'present':
                tagColor = 'border-color:#28a745; color:white;'; // vert
                textColor = 'color:#28a745;'; // rouge pour inconnu
                break;
            case 'deja_pointé':
                tagColor = 'border-color:#ffc107; color:white;'; // orange
                textColor = 'color:#ffc107;'; // rouge pour inconnu
                break;
            default:
                tagColor = 'border-color:#dc3545; color:white;'; // rouge pour inconnu
                textColor = 'color:#dc3545;'; // rouge pour inconnu

            }


            historyList.unshift(`<div class="row"><strong style="${textColor}">${displayText}</strong> <small>${now}</small> <span class="tag qr" style="${textColor}">${data.status.toUpperCase()}</span></div>`);
            if(historyList.length > 20) historyList.pop();
            document.getElementById('history').innerHTML = historyList.join('');
        })
        .catch(err => console.error('Erreur vérif QR:', err));
    }

    scanner.addListener('scan', function(content) {
        if (!content) return;
        document.getElementById('qrValue').value = content;
        verifyQR(content);
    });
});
