import Image from "next/image"
import Link from "next/link"
import { ArrowRight } from "lucide-react"

import { Button } from "@/components/ui/button"
import { Card, CardContent } from "@/components/ui/card"
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs"

export default function ConsejosPage() {
  const articles = [
    {
      id: 1,
      title: "Rutina Diaria para Piel Radiante",
      excerpt: "Descubre los pasos esenciales para mantener tu piel saludable y radiante usando productos naturales.",
      content:
        "Una buena rutina de cuidado de la piel es fundamental para mantenerla saludable y radiante. Comienza con una limpieza suave por la mañana y la noche, utilizando jabones naturales que no alteren el pH de tu piel. Sigue con un tónico natural para equilibrar y preparar la piel para los siguientes productos. Aplica un sérum con ingredientes activos según tus necesidades específicas. Hidrata siempre tu piel, incluso si es grasa, con una crema o aceite adecuado para tu tipo de piel. Por último, no olvides la protección solar durante el día, incluso en días nublados. Complementa tu rutina con exfoliaciones suaves 1-2 veces por semana para eliminar células muertas y permitir una mejor absorción de los productos.",
      image: "/images/womanfacewash.png",
      category: "Cuidado Facial",
      date: "10/04/2023",
      author: "Dra. Laura Martínez",
    },
    {
      id: 2,
      title: "Beneficios de los Jabones Artesanales",
      excerpt: "Conoce por qué los jabones artesanales son mejores para tu piel y para el medio ambiente.",
      content:
        "Los jabones artesanales ofrecen numerosos beneficios frente a los jabones comerciales. Al estar elaborados con ingredientes naturales como aceites vegetales, mantecas y aceites esenciales, respetan el manto ácido de la piel y no eliminan sus aceites naturales. Contienen glicerina natural, un humectante que ayuda a mantener la piel hidratada. Al no contener detergentes sintéticos, conservantes artificiales ni fragancias químicas, son ideales para pieles sensibles o con condiciones como eczema o psoriasis. Además, su producción tiene un menor impacto ambiental: utilizan ingredientes biodegradables, suelen venir en envases mínimos o reciclables, y su proceso de fabricación requiere menos energía y genera menos residuos que la producción industrial.",
      image: "/images/jabonesapilados.png",
      category: "Productos Naturales",
      date: "22/05/2023",
      author: "Carlos Rodríguez",
    },
    {
      id: 3,
      title: "Protección Solar Natural",
      excerpt: "Aprende a proteger tu piel del sol de manera efectiva y natural con nuestros productos.",
      content:
        "La protección solar es esencial durante todo el año, no solo en verano. Los protectores solares naturales utilizan filtros físicos como el óxido de zinc o el dióxido de titanio, que crean una barrera en la superficie de la piel que refleja los rayos UV. A diferencia de los filtros químicos, estos actúan inmediatamente tras su aplicación y suelen ser más seguros para pieles sensibles. Para una protección óptima, aplica generosamente el protector solar 15-30 minutos antes de la exposición y reaplica cada 2 horas o después de nadar o sudar. Complementa la protección con sombreros, gafas de sol y ropa adecuada. Recuerda que incluso los protectores solares naturales deben usarse correctamente para ser efectivos.",
      image: "/images/fpsface1.png",
      category: "Protección Solar",
      date: "15/06/2023",
      author: "Dr. Miguel Sánchez",
    },
    {
      id: 4,
      title: "Cómo Elegir el Desodorante Natural Adecuado",
      excerpt: "Guía para seleccionar el desodorante natural que mejor se adapte a tus necesidades y estilo de vida.",
      content:
        "Los desodorantes naturales funcionan de manera diferente a los antitranspirantes convencionales. En lugar de bloquear los poros con sales de aluminio, utilizan ingredientes como el bicarbonato de sodio, arcillas, almidones y aceites esenciales para neutralizar el olor y absorber la humedad. Al elegir un desodorante natural, considera tu tipo de piel: si es sensible, busca opciones sin bicarbonato. Ten en cuenta tu nivel de actividad física y elige fórmulas más potentes si haces mucho ejercicio. Puede haber un período de adaptación de 2-4 semanas al cambiar de un antitranspirante convencional a un desodorante natural, durante el cual tu cuerpo elimina toxinas acumuladas. Si experimentas irritación, prueba diferentes fórmulas hasta encontrar la adecuada para ti.",
      image: "/images/desodorante1.png",
      category: "Productos Naturales",
      date: "03/07/2023",
      author: "Ana López",
    },
    {
      id: 5,
      title: "Hidratación Profunda para Pieles Secas",
      excerpt: "Consejos y tratamientos para combatir la sequedad cutánea con ingredientes naturales.",
      content:
        "Las pieles secas requieren una hidratación especial para mantenerlas saludables y confortables. Comienza con una limpieza suave que no elimine los aceites naturales; los jabones con aceites de coco, oliva o karité son excelentes opciones. Aplica tu hidratante sobre la piel ligeramente húmeda para sellar la humedad. Busca ingredientes como ácido hialurónico, glicerina, aloe vera, manteca de karité y aceites vegetales como jojoba o argán. Considera usar un humidificador en ambientes secos o con calefacción. Exfolia suavemente 1-2 veces por semana para eliminar células muertas que impiden la absorción de productos hidratantes. Bebe suficiente agua y consume alimentos ricos en ácidos grasos omega-3 para hidratar tu piel desde el interior.",
      image: "/images/woman1.png",
      category: "Cuidado Facial",
      date: "20/03/2023",
      author: "Dra. Elena Torres",
    },
    {
      id: 6,
      title: "Aceites Esenciales para el Bienestar",
      excerpt: "Descubre cómo los aceites esenciales pueden mejorar tu salud física y emocional.",
      content:
        "Los aceites esenciales son compuestos aromáticos extraídos de plantas que ofrecen numerosos beneficios para la salud y el bienestar. La lavanda promueve la relajación y mejora la calidad del sueño; el eucalipto despeja las vías respiratorias y alivia la congestión; la menta estimula la concentración y alivia dolores de cabeza; el árbol de té tiene propiedades antimicrobianas y ayuda a combatir el acné; y la manzanilla calma la piel irritada y reduce el estrés. Puedes utilizarlos en difusores, añadirlos a baños relajantes, incorporarlos en productos para el cuidado de la piel o usarlos en masajes terapéuticos. Recuerda que deben diluirse adecuadamente antes de aplicarse sobre la piel y que algunos pueden no ser adecuados para embarazadas, niños pequeños o mascotas.",
      image: "/images/jaboncalendula.png",
      category: "Aromaterapia",
      date: "08/05/2023",
      author: "Roberto Gómez",
    },
    {
      id: 7,
      title: "Cuidado Natural del Cabello",
      excerpt: "Aprende a mantener tu cabello saludable y brillante con productos e ingredientes naturales.",
      content:
        "El cuidado natural del cabello comienza con la elección de champús sin sulfatos ni siliconas, que limpian suavemente sin eliminar los aceites naturales. Complementa con acondicionadores naturales que contengan mantecas y aceites vegetales para hidratar y suavizar. El aceite de coco es excelente para tratamientos profundos: aplícalo en el cabello seco antes del lavado y déjalo actuar al menos 30 minutos. El vinagre de manzana diluido en agua puede usarse como enjuague final para equilibrar el pH y aportar brillo. Limita el uso de herramientas de calor y protege tu cabello con aceites como el de argán antes de utilizarlas. Cepilla suavemente con cepillos de cerdas naturales para distribuir los aceites naturales desde la raíz hasta las puntas.",
      image: "/images/womanspa.png",
      category: "Cuidado Capilar",
      date: "12/04/2023",
      author: "Patricia Hernández",
    },
    {
      id: 8,
      title: "Alimentación para una Piel Saludable",
      excerpt: "Conoce los alimentos que nutren tu piel desde el interior y promueven un aspecto radiante.",
      content:
        "La alimentación juega un papel fundamental en la salud de nuestra piel. Los alimentos ricos en antioxidantes como bayas, espinacas y tomates combaten los radicales libres y previenen el envejecimiento prematuro. Los ácidos grasos omega-3 presentes en pescados grasos, nueces y semillas de chía fortalecen la barrera cutánea y reducen la inflamación. Las proteínas son esenciales para la producción de colágeno y elastina, mientras que la vitamina C (cítricos, pimientos, brócoli) es crucial para la síntesis de colágeno. La vitamina E (aguacate, almendras) protege contra el daño solar y la vitamina A (batata, zanahoria) promueve la renovación celular. Mantente bien hidratado bebiendo suficiente agua y limita el consumo de azúcares refinados, grasas trans y alcohol, que pueden provocar inflamación y acelerar el envejecimiento.",
      image: "/images/healthy-toast.png",
      category: "Nutrición",
      date: "25/06/2023",
      author: "Dr. Javier Martínez",
    },
    {
      id: 9,
      title: "Remedios Naturales para el Acné",
      excerpt: "Soluciones efectivas y naturales para combatir el acné y las imperfecciones cutáneas.",
      content:
        "El acné puede tratarse eficazmente con remedios naturales que equilibran la producción de sebo y combaten las bacterias. El árbol de té tiene potentes propiedades antibacterianas; aplica el aceite diluido directamente sobre las imperfecciones. La arcilla verde absorbe el exceso de grasa y reduce la inflamación; úsala como mascarilla 1-2 veces por semana. El aloe vera calma la piel irritada y reduce el enrojecimiento. El vinagre de manzana, diluido en agua, ayuda a equilibrar el pH de la piel. La miel de Manuka tiene propiedades antibacterianas y cicatrizantes. Además de estos tratamientos tópicos, mantén una rutina de limpieza suave pero constante, evita tocar tu rostro con las manos, cambia regularmente las fundas de almohada y considera eliminar lácteos y alimentos con alto índice glucémico de tu dieta, ya que pueden exacerbar el acné en algunas personas.",
      image: "/images/jaboncarbon2.png",
      category: "Cuidado Facial",
      date: "18/07/2023",
      author: "Dra. Laura Martínez",
    },
  ]

  const categories = [
    "Todos",
    "Cuidado Facial",
    "Productos Naturales",
    "Protección Solar",
    "Aromaterapia",
    "Cuidado Capilar",
    "Nutrición",
  ]

  return (
    <main className="flex-1">
      <section className="bg-[#69aba1]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h1 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl md:text-5xl">
                Consejos y Recomendaciones
              </h1>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Aprende a cuidar tu piel y tu bienestar de forma natural con nuestros consejos, guías y recomendaciones
                de expertos.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section className="py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <Tabs defaultValue="Todos" className="w-full">
            <TabsList className="mb-8 flex w-full flex-wrap justify-start gap-2">
              {categories.map((category) => (
                <TabsTrigger
                  key={category}
                  value={category}
                  className="data-[state=active]:bg-[#69aba1] data-[state=active]:text-white"
                >
                  {category}
                </TabsTrigger>
              ))}
            </TabsList>
            {categories.map((category) => (
              <TabsContent key={category} value={category} className="w-full">
                <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                  {articles
                    .filter((article) => category === "Todos" || article.category === category)
                    .map((article) => (
                      <Card key={article.id} className="overflow-hidden border-[#b0cccb]">
                        <div className="relative">
                          <Image
                            src={article.image || "/placeholder.svg"}
                            alt={article.title}
                            width={500}
                            height={300}
                            className="h-[200px] w-full object-cover transition-transform hover:scale-105"
                          />
                        </div>
                        <CardContent className="p-6">
                          <div className="mb-2 flex items-center justify-between">
                            <span className="text-sm text-[#69aba1]">{article.category}</span>
                            <span className="text-sm text-gray-500">{article.date}</span>
                          </div>
                          <h3 className="mb-2 text-xl font-bold text-[#69aba1]">{article.title}</h3>
                          <p className="mb-4 text-sm text-gray-700 line-clamp-3">{article.excerpt}</p>
                          <div className="mt-4 flex items-center justify-between">
                            <span className="text-sm text-gray-500">Por: {article.author}</span>
                            <Link
                              href={`/consejos/${article.id}`}
                              className="inline-flex items-center text-[#69aba1] hover:underline"
                            >
                              Leer más
                              <ArrowRight className="ml-1 h-4 w-4" />
                            </Link>
                          </div>
                        </CardContent>
                      </Card>
                    ))}
                </div>
              </TabsContent>
            ))}
          </Tabs>
        </div>
      </section>

      <section className="bg-[#e2ccc6]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="grid gap-6 lg:grid-cols-2 lg:gap-12">
            <div className="flex items-center justify-center">
              <Image
                src="/images/healthy-breakfast.png"
                alt="Consejos de alimentación saludable"
                width={500}
                height={500}
                className="rounded-lg object-cover"
              />
            </div>
            <div className="flex flex-col justify-center space-y-4">
              <div className="space-y-2">
                <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                  Nuestro Compromiso con la Educación
                </h2>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Creemos que un consumidor informado toma mejores decisiones para su salud y bienestar. Por eso, nos
                  comprometemos a compartir conocimientos sobre ingredientes, procesos y beneficios de los productos
                  naturales.
                </p>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Todos nuestros artículos son redactados por expertos en dermatología, cosmética natural y bienestar, y
                  están respaldados por investigaciones científicas actualizadas.
                </p>
              </div>
              <div>
                <Link href="/contacto">
                  <Button className="bg-[#69aba1] hover:bg-[#69aba1]/90">
                    Solicitar un Tema
                    <ArrowRight className="ml-2 h-4 w-4" />
                  </Button>
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">Preguntas Frecuentes</h2>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Respuestas a las dudas más comunes sobre el cuidado natural de la piel y el uso de productos
                artesanales.
              </p>
            </div>
          </div>
          <div className="mt-12 grid gap-6 md:grid-cols-2 lg:gap-12">
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#69aba1]">
                  ¿Por qué debería cambiar a productos naturales?
                </h3>
                <p className="text-gray-700">
                  Los productos naturales están libres de químicos potencialmente dañinos como parabenos, ftalatos y
                  sulfatos, que pueden irritar la piel y alterar el sistema hormonal. Además, son más respetuosos con el
                  medio ambiente tanto en su producción como en su disposición final.
                </p>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#69aba1]">¿Los productos naturales son efectivos?</h3>
                <p className="text-gray-700">
                  Sí, los ingredientes naturales han sido utilizados durante siglos por sus propiedades beneficiosas.
                  Muchos activos naturales como el ácido salicílico del sauce, la vitamina C de los cítricos o los
                  antioxidantes del té verde tienen eficacia comprobada científicamente.
                </p>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#69aba1]">
                  ¿Cómo sé qué productos son adecuados para mi tipo de piel?
                </h3>
                <p className="text-gray-700">
                  Para pieles secas, busca ingredientes hidratantes como aceites vegetales, manteca de karité o ácido
                  hialurónico. Para pieles grasas, ingredientes como arcilla, árbol de té o ácido salicílico. Para
                  pieles sensibles, caléndula, avena o aloe vera. Si tienes dudas, contáctanos para una recomendación
                  personalizada.
                </p>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#69aba1]">¿Cuánto tiempo tardaré en ver resultados?</h3>
                <p className="text-gray-700">
                  Los resultados varían según el producto y la condición de la piel. Algunos beneficios como la
                  hidratación son inmediatos, mientras que otros como la reducción de manchas o mejora de la textura
                  pueden tomar de 4 a 8 semanas, que es el tiempo que tarda la piel en renovarse completamente.
                </p>
              </CardContent>
            </Card>
          </div>
        </div>
      </section>

      <section className="bg-[#abb8a8]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                Suscríbete a Nuestro Boletín
              </h2>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Recibe consejos de belleza, recetas caseras y ofertas exclusivas directamente en tu bandeja de entrada.
              </p>
            </div>
            <div className="w-full max-w-md space-y-2">
              <form className="flex space-x-2">
                <input
                  className="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                  placeholder="Tu correo electrónico"
                  type="email"
                  required
                />
                <Button type="submit" className="bg-[#69aba1] hover:bg-[#69aba1]/90">
                  Suscribirse
                </Button>
              </form>
              <p className="text-xs text-gray-500">
                Al suscribirte, aceptas nuestra política de privacidad. No compartiremos tu información con terceros.
              </p>
            </div>
          </div>
        </div>
      </section>
    </main>
  )
}
