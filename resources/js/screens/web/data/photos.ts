// Image inventory: every project photo supplied by the client (PICTURES.zip), optimised to WebP
// in public/images/<category>/. `original` traces each file back to the client's source photo.
export type PhotoCategory =
  | "cedar-shake"
  | "asphalt-roofing"
  | "copper-roofing"
  | "siding"
  | "decks"
  | "construction"
  | "bathrooms"
  | "remodeling"
  | "painting";

export interface Photo {
  src: string;
  w: number;
  h: number;
  alt: string;
  category: PhotoCategory;
  original: string;
}

const p = (src: string, w: number, h: number, category: PhotoCategory, alt: string, original: string): Photo => ({ src, w, h, category, alt, original });

export const photos = {
  cedarEstate: p("/images/cedar-shake/cedar-shake-estate-aerial.webp", 1206, 818, "cedar-shake", "Aerial view of a shingle-style home with a natural cedar shake roof and brick chimneys", "IMG_2022.jpeg"),
  cedarCupola: p("/images/cedar-shake/cedar-shake-cupola-roof.webp", 1206, 557, "cedar-shake", "New cedar shake roof with skylights beside a gray cupola tower", "IMG_2021.jpeg"),
  asphaltAerial: p("/images/asphalt-roofing/asphalt-roof-aerial.webp", 1206, 648, "asphalt-roofing", "Aerial view of a gray architectural asphalt roof on a two-story home", "IMG_2018.jpeg"),
  asphaltBrick: p("/images/asphalt-roofing/brick-home-asphalt-roof.webp", 1206, 660, "asphalt-roofing", "Brick home with a charcoal architectural asphalt shingle roof", "IMG_2019.jpeg"),
  asphaltChimney: p("/images/asphalt-roofing/architectural-shingles-chimney.webp", 1206, 764, "asphalt-roofing", "Architectural asphalt shingles meeting a stone chimney on a white home", "IMG_2020.jpeg"),
  copperFlashing: p("/images/copper-roofing/copper-chimney-flashing.webp", 1206, 860, "copper-roofing", "Custom copper flashing wrapping the base of a brick chimney", "IMG_2024.jpeg"),
  copperCap: p("/images/copper-roofing/copper-chimney-cap-lake.webp", 1206, 830, "copper-roofing", "Brick chimney with copper flashing and cap overlooking a lake", "IMG_2025.jpeg"),
  sidingColonial: p("/images/siding/colonial-gray-siding.webp", 1206, 779, "siding", "Colonial home finished in gray siding with white trim", "IMG_2015.jpeg"),
  lakeHomeRear: p("/images/construction/modern-lake-home-rear.webp", 2000, 1500, "construction", "Rear of a new modern farmhouse with standing-seam metal roof and two levels of decks", "67630585204__40A15F89…fullsizerender.JPEG"),
  lakeHomeFacade: p("/images/construction/modern-lake-home-facade.webp", 2000, 1020, "construction", "Wide view of a new gambrel-roof lake home with wood siding", "IMG_1066.JPEG"),
  lakeHomeWall: p("/images/construction/lake-home-stone-wall.webp", 2000, 1500, "construction", "New lake home above a fieldstone retaining wall", "IMG_1070.JPEG"),
  lakeHomeSide: p("/images/construction/lake-home-decks-side.webp", 2000, 1500, "construction", "Side elevation of a new home with stacked cable-rail decks", "IMG_0048.JPEG"),
  stoneGarage: p("/images/construction/stone-garage-deck-above.webp", 2000, 1500, "construction", "Stone-clad garage with a roof deck above", "IMG_1069.JPEG"),
  coveredPatio: p("/images/construction/covered-patio-wood-siding.webp", 2000, 1500, "construction", "Covered bluestone patio beneath a deck with vertical wood siding", "IMG_1072.JPEG"),
  framing: p("/images/construction/framing-in-progress.webp", 2000, 1500, "construction", "Aerial view of a home addition being framed", "6E116105-…663A1F.JPG"),
  deckAdditionProgress: p("/images/construction/deck-addition-in-progress.webp", 2000, 1500, "construction", "Large deck addition under construction on a multi-level home", "D955CA23-…5AF.JPG"),
  additionWrap: p("/images/construction/addition-framing-wrap.webp", 2000, 1125, "construction", "Two-story addition sheathed in house wrap", "20160322_172545.jpg"),
  additionSheathing: p("/images/construction/addition-sheathing.webp", 640, 360, "construction", "Addition being sheathed alongside an existing colonial home", "IMG_3458.jpeg"),
  garageStart: p("/images/construction/garage-addition-start.webp", 640, 360, "construction", "Site preparation for a garage addition", "IMG_3153.jpeg"),
  sunroom: p("/images/construction/sunroom-addition.webp", 2000, 1500, "construction", "New sunroom addition with tall white-framed windows", "IMG_7015.JPEG"),
  deckLake: p("/images/decks/cable-rail-deck-lake-view.webp", 2000, 1500, "decks", "Composite deck with cable railing overlooking a lake", "IMG_0877.JPEG"),
  deckCorner: p("/images/decks/cable-rail-deck-corner.webp", 2000, 1500, "decks", "Corner of a cable-rail deck with lake view", "IMG_0879.JPEG"),
  deckPost: p("/images/decks/cable-rail-post-detail.webp", 1500, 2000, "decks", "Detail of a cable railing post and top rail", "IMG_0882.JPEG"),
  deckPostCorner: p("/images/decks/composite-deck-corner-post.webp", 1500, 2000, "decks", "Mitred corner post on a composite deck", "IMG_0883.JPEG"),
  porch: p("/images/decks/covered-porch-deck.webp", 2000, 1125, "decks", "Covered porch with white railings and columns", "20141028_085744.jpg"),
  rearDeck: p("/images/decks/rear-deck-white-railing.webp", 2000, 1125, "decks", "Rear deck with white railings across the back of a home", "20150427_100509.jpg"),
  bathroom: p("/images/bathrooms/bathroom-freestanding-tub.webp", 2000, 1500, "bathrooms", "Remodeled bathroom with freestanding tub, white vanity and slate tile floor", "FullSizeRender.JPEG"),
  livingBeams: p("/images/remodeling/open-living-room-beams.webp", 2000, 1500, "remodeling", "Open living room with exposed wood beams and lake view", "IMG_7335.JPEG"),
  staircase: p("/images/remodeling/oak-staircase-iron-balusters.webp", 360, 640, "remodeling", "Oak staircase with iron balusters", "IMG_6162.jpeg"),
  landing: p("/images/remodeling/stair-landing-hardwood.webp", 360, 640, "remodeling", "Stair landing with hardwood floors", "IMG_6157.jpeg"),
  bonusRoom: p("/images/remodeling/bonus-room-finished.webp", 640, 360, "remodeling", "Finished bonus room with hardwood floors and recessed lighting", "IMG_6173.jpeg"),
  portico: p("/images/remodeling/entry-portico-wood-door.webp", 1144, 2000, "remodeling", "Entry portico with stained wood ceiling and wood front door", "image4.jpeg"),
  frontDoor: p("/images/remodeling/oak-front-door.webp", 1500, 2000, "remodeling", "Oak four-panel front door with white trim", "image5.jpeg"),
  sageRoom: p("/images/painting/sage-room-finished.webp", 640, 364, "painting", "Freshly painted sage-green room", "IMG_6592.jpg"),
  sageLiving: p("/images/painting/sage-living-room.webp", 640, 368, "painting", "Sage-green living room after interior painting", "IMG_6593.jpg"),
  sageReading: p("/images/painting/sage-room-reading-corner.webp", 640, 368, "painting", "Reading corner in a repainted room", "IMG_6594.jpg"),
  paintPrep: p("/images/painting/interior-painting-prep.webp", 640, 366, "painting", "Room protected and prepared for interior painting", "IMG_6596.jpg"),
  paintFinish: p("/images/painting/interior-painting-finish.webp", 640, 368, "painting", "Interior painting nearing completion", "IMG_6597.jpg"),
  paintSupplies: p("/images/painting/painting-supplies.webp", 640, 368, "painting", "Painting supplies set up on site", "IMG_6598.jpg"),
  office: p("/images/painting/office-repainted.webp", 640, 366, "painting", "Repainted office", "IMG_6599.jpg"),
  sittingRoom: p("/images/painting/sitting-room-repainted.webp", 640, 360, "painting", "Repainted sitting room", "IMG_6600.jpg"),
  commercialBefore: p("/images/remodeling/commercial-exterior-before.webp", 299, 168, "remodeling", "Commercial storefront before exterior finishing", "image-6.png"),
  commercialPrep: p("/images/remodeling/commercial-interior-preparation.webp", 299, 168, "remodeling", "Commercial interior during preparation", "image.png"),
  commercialWork: p("/images/remodeling/commercial-interior-work.webp", 299, 168, "remodeling", "Commercial interior with wall finishes in progress", "image-2.png"),
  commercialProgress: p("/images/remodeling/commercial-interior-progress.webp", 299, 168, "remodeling", "Commercial interior during installation", "image-4.png"),
  commercialCounter: p("/images/remodeling/commercial-counter-finished.webp", 299, 168, "remodeling", "Finished commercial counter and interior trim", "image-3.png"),
  commercialDining: p("/images/remodeling/commercial-dining-finished.webp", 299, 168, "remodeling", "Finished dining space with painted paneling and trim", "image-5.png"),
  commercialFinished: p("/images/remodeling/commercial-exterior-finished.webp", 299, 245, "remodeling", "Finished commercial storefront with wood trim", "image-7.png"),
  completedHouse: p("/images/construction/house-completed-exterior.webp", 300, 225, "construction", "Completed light-sided house with an asphalt shingle roof", "image-8.png"),
  winterHouse: p("/images/construction/existing-house-in-winter.webp", 300, 225, "construction", "Dark-sided house photographed in winter", "image-9.png"),
  houseFrame: p("/images/construction/house-framing-stage.webp", 300, 225, "construction", "House framing under construction", "image-10.png"),
  barnFramingSlab: p("/images/construction/barn-framing-on-slab.webp", 300, 225, "construction", "Barn frame under construction on a concrete slab with a ladder against the wall", "image-11.png"),
  barnInteriorFrame: p("/images/construction/barn-interior-framing-scaffold.webp", 225, 300, "construction", "Interior of a barn frame with exposed rafters, scaffolding and a ladder", "image-12.png"),
  barnFramingEquipment: p("/images/construction/barn-framing-with-equipment.webp", 300, 225, "construction", "Barn framing with a tractor and stacked lumber on a site with patchy snow", "image-13.png"),
  barnSnow: p("/images/construction/barn-in-snow-weathered-siding.webp", 300, 225, "construction", "Weathered wood barn with snow on its roof in winter", "image-14.png"),
  barnFinished: p("/images/construction/barn-finished-weathered-siding.webp", 300, 225, "construction", "Finished weathered wood barn with a gray asphalt shingle roof", "image-15.png"),
} satisfies Record<string, Photo>;

export const roofingPhotos: Photo[] = [photos.asphaltAerial, photos.asphaltBrick, photos.asphaltChimney, photos.cedarEstate, photos.cedarCupola, photos.copperFlashing, photos.copperCap];
export const commercialSequence: Photo[] = [photos.commercialBefore, photos.commercialPrep, photos.commercialWork, photos.commercialProgress, photos.commercialCounter, photos.commercialDining, photos.commercialFinished];
export const barnSequence: Photo[] = [photos.barnFramingSlab, photos.barnInteriorFrame, photos.barnFramingEquipment, photos.barnSnow, photos.barnFinished];
export const allPhotos: Photo[] = [...roofingPhotos, ...Object.values(photos).filter((photo) => !roofingPhotos.includes(photo) && photo !== photos.additionWrap)];

export const galleryFilters: { id: "all" | PhotoCategory | "roofing"; label: string }[] = [
  { id: "all", label: "All work" },
  { id: "roofing", label: "Roofing" },
  { id: "cedar-shake", label: "Cedar shake" },
  { id: "asphalt-roofing", label: "Asphalt" },
  { id: "copper-roofing", label: "Copper" },
  { id: "siding", label: "Siding" },
  { id: "construction", label: "New construction" },
  { id: "decks", label: "Decks" },
  { id: "bathrooms", label: "Bathrooms" },
  { id: "remodeling", label: "Remodeling" },
  { id: "painting", label: "Painting" },
];

const roofing: PhotoCategory[] = ["cedar-shake", "asphalt-roofing", "copper-roofing"];
export function filterPhotos(filter: string): Photo[] {
  if (filter === "all") return allPhotos;
  if (filter === "roofing") return allPhotos.filter((ph) => roofing.includes(ph.category));
  return allPhotos.filter((ph) => ph.category === filter);
}
