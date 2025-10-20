
export default function LabelColor({color, textColor = '#ffffff', children}){
    return (
        <div className="px-2 py-0.5 rounded-lg flex items-center justify-center transition-colors duration-300 text-xs font-bold"
             style={{
                 backgroundColor: color,
                 color: textColor
             }}>
            {children}
        </div>
    )
}
