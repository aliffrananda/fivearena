<svg viewBox="0 0 420 170" class="{{ $class ?? '' }}" style="{{ $style ?? '' }}" aria-hidden="true">
    <defs>
        <filter id="cloudBlur{{ $id }}" x="-20%" y="-30%" width="140%" height="160%"><feGaussianBlur stdDeviation="7"/></filter>
    </defs>
    <g fill="#fff" filter="url(#cloudBlur{{ $id }})">
        <circle cx="95" cy="112" r="48"/><circle cx="165" cy="82" r="62"/>
        <circle cx="250" cy="96" r="56"/><circle cx="325" cy="116" r="44"/>
        <rect x="60" y="108" width="300" height="46" rx="23"/>
    </g>
</svg>
